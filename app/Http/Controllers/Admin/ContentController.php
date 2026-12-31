<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dashboard;
use App\Models\DashboardContent;
use App\Services\SpreadsheetDatasetParser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentController extends Controller
{
    /** @var list<string> */
    public const CHART_TYPES = ['bar', 'bar-horizontal', 'pie', 'line', 'table'];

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
            'secretariat.name' => ['required', 'string', 'max:255'],
            'secretariat.role' => ['required', 'string', 'max:255'],
            'secretariat.photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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
            );

            if ($photoToDelete !== null) {
                $photosToDelete[] = $photoToDelete;
            }
        }

        $photoToDelete = $this->updatePhoto(
            $content['secretariat'],
            $request->file('secretariat.photo'),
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
                $rules["blocks.{$index}.chartType"] = ['required', Rule::in(self::CHART_TYPES)];
                $rules["blocks.{$index}.data"] = ['nullable', 'string', 'max:200000'];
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
                [$columns, $rows] = $this->decodeDataset($validated['blocks'][$index]['data'] ?? null, $index);
                $content['pages'][$slug]['blocks'][$index]['title'] = $validated['blocks'][$index]['title'];
                $content['pages'][$slug]['blocks'][$index]['chartType'] = $validated['blocks'][$index]['chartType'];
                $content['pages'][$slug]['blocks'][$index]['columns'] = $columns;
                $content['pages'][$slug]['blocks'][$index]['rows'] = $rows;
                unset($content['pages'][$slug]['blocks'][$index]['data']);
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
    private function updatePhoto(array &$person, ?UploadedFile $photo): ?string
    {
        $currentPhoto = $person['photo'] ?? null;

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
     * Parse an uploaded Excel/CSV file for a chart and return its dataset as JSON.
     */
    public function parseChart(Request $request, SpreadsheetDatasetParser $parser, string $slug, int $index): JsonResponse
    {
        $this->resolveBlock($slug, $index);

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:4096'],
        ]);

        return response()->json($parser->parse($request->file('file')));
    }

    /**
     * Download a CSV template matching a chart's current columns.
     */
    public function chartTemplate(string $slug, int $index): StreamedResponse
    {
        $block = $this->resolveBlock($slug, $index);
        $columns = (isset($block['columns']) && is_array($block['columns']) && $block['columns'] !== [])
            ? array_map(static fn ($column): string => (string) $column, $block['columns'])
            : ['Kategori', 'Jumlah'];

        $filename = 'template-grafik-'.$slug.'-'.($index + 1).'.csv';

        return response()->streamDownload(function () use ($columns): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $columns);
            $example = [];

            foreach (array_keys($columns) as $position) {
                $example[] = $position === 0 ? 'Contoh kategori' : '0';
            }

            fputcsv($handle, $example);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveBlock(string $slug, int $index): array
    {
        $page = Dashboard::homepage()->findPage($slug);

        abort_unless($page !== null, 404);

        $block = $page['blocks'][$index] ?? null;

        abort_unless(is_array($block) && ($block['type'] ?? null) === 'chart', 404);

        return $block;
    }

    /**
     * Decode and validate a structured chart dataset submitted as JSON.
     *
     * @return array{0: list<string>, 1: list<list<string|int|float>>}
     */
    private function decodeDataset(?string $json, int $index): array
    {
        $errorKey = "blocks.{$index}.data";
        $json = trim((string) $json);

        if ($json === '') {
            return [['Kategori', 'Jumlah'], []];
        }

        $decoded = json_decode($json, true);

        if (
            ! is_array($decoded)
            || ! isset($decoded['columns'], $decoded['rows'])
            || ! is_array($decoded['columns'])
            || ! is_array($decoded['rows'])
        ) {
            throw ValidationException::withMessages([
                $errorKey => 'Data grafik tidak valid. Silakan unggah ulang file Excel/CSV.',
            ]);
        }

        $columns = array_values(array_map(static fn ($column): string => trim((string) $column), $decoded['columns']));
        $rows = array_values(array_map(
            static fn ($row): array => array_values(is_array($row) ? $row : []),
            $decoded['rows'],
        ));

        SpreadsheetDatasetParser::validateColumnsRows($columns, $rows, $errorKey);

        $rows = array_map(static function (array $row): array {
            $row[0] = (string) $row[0];

            for ($position = 1, $count = count($row); $position < $count; $position++) {
                $number = (float) $row[$position];
                $row[$position] = floor($number) === $number ? (int) $number : $number;
            }

            return $row;
        }, $rows);

        return [$columns, $rows];
    }
}
