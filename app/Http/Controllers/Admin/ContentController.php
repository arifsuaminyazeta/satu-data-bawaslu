<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dashboard;
use App\Models\DashboardContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ContentController extends Controller
{
    public function index(): View
    {
        return view('admin.content.index', [
            'dashboard' => Dashboard::homepage(),
        ]);
    }

    public function editHome(): View
    {
        return view('admin.content.home', [
            'dashboard' => Dashboard::homepage(),
        ]);
    }

    public function editPage(string $slug): View
    {
        $dashboard = Dashboard::homepage();
        $page = $dashboard->findPage($slug);

        abort_unless($page, 404);

        $category = collect($dashboard->categories)->firstWhere('title', $page['category']);

        return view('admin.content.page', [
            'dashboard' => $dashboard,
            'page' => $page,
            'categoryDescription' => $category['description'] ?? '',
        ]);
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $dashboard = Dashboard::homepage();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:255'],
            'posterLabel' => ['required', 'string', 'max:100'],
            'posterTitle' => ['required', 'string', 'max:255'],
            'sectionTitle' => ['required', 'string', 'max:255'],
            'commissioners' => ['required', 'array', 'size:'.count($dashboard->commissioners)],
            'commissioners.*.name' => ['required', 'string', 'max:255'],
            'commissioners.*.role' => ['required', 'string', 'max:255'],
            'commissioners.*.assignments' => ['nullable', 'string', 'max:5000'],
            'commissioners.*.photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'commissioners.*.removePhoto' => ['sometimes', 'boolean'],
            'secretariat.name' => ['required', 'string', 'max:255'],
            'secretariat.role' => ['required', 'string', 'max:255'],
            'secretariat.photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'secretariat.removePhoto' => ['sometimes', 'boolean'],
            'taskRoles' => ['nullable', 'string', 'max:5000'],
            'divisions' => ['nullable', 'string', 'max:5000'],
            'quickLinks' => ['nullable', 'string', 'max:5000'],
        ]);

        $content = $dashboard->toArray();
        $content['title'] = $validated['title'];
        $content['subtitle'] = $validated['subtitle'];
        $content['posterLabel'] = $validated['posterLabel'];
        $content['posterTitle'] = $validated['posterTitle'];
        $content['sectionTitle'] = $validated['sectionTitle'];
        $content['secretariat']['name'] = $validated['secretariat']['name'];
        $content['secretariat']['role'] = $validated['secretariat']['role'];
        $content['taskRoles'] = $this->lines($validated['taskRoles'] ?? '');
        $content['divisions'] = $this->lines($validated['divisions'] ?? '');
        $content['quickLinks'] = $this->lines($validated['quickLinks'] ?? '');
        $photosToDelete = [];

        foreach ($validated['commissioners'] as $index => $commissioner) {
            $content['commissioners'][$index]['name'] = $commissioner['name'];
            $content['commissioners'][$index]['role'] = $commissioner['role'];
            $content['commissioners'][$index]['assignments'] = $this->lines($commissioner['assignments'] ?? '');
            $photoToDelete = $this->updatePhoto(
                $content['commissioners'][$index],
                $request->file("commissioners.{$index}.photo"),
                (bool) ($commissioner['removePhoto'] ?? false),
            );

            if ($photoToDelete !== null) {
                $photosToDelete[] = $photoToDelete;
            }
        }

        $photoToDelete = $this->updatePhoto(
            $content['secretariat'],
            $request->file('secretariat.photo'),
            (bool) ($validated['secretariat']['removePhoto'] ?? false),
        );

        if ($photoToDelete !== null) {
            $photosToDelete[] = $photoToDelete;
        }

        $this->saveContent($content);

        foreach ($photosToDelete as $photo) {
            $this->deleteUploadedPhoto($photo);
        }

        return redirect()->route('admin.content.home')->with('status', 'Konten beranda berhasil diperbarui.');
    }

    public function updatePage(Request $request, string $slug): RedirectResponse
    {
        $dashboard = Dashboard::homepage();
        $page = $dashboard->findPage($slug);

        abort_unless($page, 404);

        $rules = [
            'navigationName' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'categoryDescription' => ['nullable', 'string', 'max:1000'],
            'title' => ['required', 'string', 'max:255'],
            'metrics' => ['nullable', 'string', 'max:5000'],
            'blocks' => ['required', 'array', 'size:'.count($page['blocks'])],
        ];

        foreach ($page['blocks'] as $index => $block) {
            if ($block['type'] === 'chart') {
                $rules["blocks.{$index}.title"] = ['required', 'string', 'max:255'];
                $rules["blocks.{$index}.dataset"] = ['nullable', 'string', 'max:50000'];
            } else {
                $rules["blocks.{$index}.body"] = ['required', 'string', 'max:5000'];
            }
        }

        $validated = $request->validate($rules);
        $content = $dashboard->toArray();
        $oldCategory = $page['category'];

        foreach ($content['categories'] as &$category) {
            if ($category['title'] !== $oldCategory) {
                continue;
            }

            $category['title'] = $validated['category'];
            $category['description'] = $validated['categoryDescription'] ?? '';

            foreach ($category['items'] as &$item) {
                if ($item['slug'] === $slug) {
                    $item['name'] = $validated['navigationName'];
                }
            }

            unset($item);
        }

        unset($category);

        $content['pages'][$slug]['title'] = $validated['title'];
        $content['pages'][$slug]['metrics'] = $this->lines($validated['metrics'] ?? '');

        foreach ($page['blocks'] as $index => $block) {
            if ($block['type'] === 'chart') {
                $content['pages'][$slug]['blocks'][$index]['title'] = $validated['blocks'][$index]['title'];
                $content['pages'][$slug]['blocks'][$index]['data'] = $this->parseDataset(
                    $validated['blocks'][$index]['dataset'] ?? '',
                    $index,
                );
            } else {
                $content['pages'][$slug]['blocks'][$index]['body'] = $validated['blocks'][$index]['body'];
            }
        }

        $this->saveContent($content);

        return redirect()->route('admin.content.page', $slug)->with('status', 'Konten halaman berhasil diperbarui.');
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function saveContent(array $content): void
    {
        $record = DashboardContent::query()->firstOrNew(['id' => 1]);
        $record->content = $content;
        $record->save();
    }

    /**
     * @param  array<string, mixed>  $person
     */
    private function updatePhoto(array &$person, ?UploadedFile $photo, bool $removePhoto): ?string
    {
        $currentPhoto = $person['photo'] ?? null;

        if ($removePhoto) {
            $person['photo'] = null;

            return is_string($currentPhoto) ? $currentPhoto : null;
        }

        if ($photo === null) {
            return null;
        }

        $newPhoto = $photo->store('bawaslu/people', 'public');

        if (! is_string($newPhoto)) {
            throw new RuntimeException('Foto tidak berhasil disimpan.');
        }

        $person['photo'] = $newPhoto;

        return is_string($currentPhoto) ? $currentPhoto : null;
    }

    private function deleteUploadedPhoto(mixed $photo): void
    {
        if (
            ! is_string($photo)
            || preg_match('#\Abawaslu/people/[A-Za-z0-9_.-]+\.(?:jpg|jpeg|png|webp)\z#i', $photo) !== 1
        ) {
            return;
        }

        if (! Storage::disk('public')->delete($photo)) {
            throw new RuntimeException('Foto lama tidak berhasil dihapus dari penyimpanan.');
        }
    }

    /**
     * @return list<string>
     */
    private function lines(string $value): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/u', $value) ?: []),
            static fn (string $line): bool => $line !== '',
        ));
    }

    /**
     * @return list<array{label: string, value: int|float}>
     */
    private function parseDataset(string $dataset, int $blockIndex): array
    {
        $rows = [];

        foreach (preg_split('/\R/u', $dataset) ?: [] as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $parts = explode('|', $line, 2);
            $label = trim($parts[0]);
            $valueText = trim($parts[1] ?? '');

            if ($label === '' || $valueText === '' || ! is_numeric($valueText)) {
                throw ValidationException::withMessages([
                    "blocks.{$blockIndex}.dataset" => 'Gunakan format Nama kategori | angka, satu baris untuk setiap data.',
                ]);
            }

            $value = (float) $valueText;

            if (! is_finite($value) || $value < 0 || $value > 1_000_000_000_000) {
                throw ValidationException::withMessages([
                    "blocks.{$blockIndex}.dataset" => 'Nilai data harus angka positif yang tidak lebih dari 1 triliun.',
                ]);
            }

            $rows[] = [
                'label' => $label,
                'value' => floor($value) === $value ? (int) $value : $value,
            ];

            if (count($rows) > 200) {
                throw ValidationException::withMessages([
                    "blocks.{$blockIndex}.dataset" => 'Maksimal 200 baris data untuk setiap grafik.',
                ]);
            }
        }

        return $rows;
    }
}
