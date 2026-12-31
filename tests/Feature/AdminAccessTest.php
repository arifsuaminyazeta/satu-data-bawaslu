<?php

namespace Tests\Feature;

use App\Models\Dashboard;
use App\Models\DashboardContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_dashboard_is_available_without_authentication(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('dashboard.page', 'jdih'))->assertOk();
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_admin_routes_require_an_admin_account(): void
    {
        $this->get(route('admin.index'))
            ->assertRedirect(route('admin.login'));

        $viewer = User::factory()->create();

        $this->actingAs($viewer)
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_viewer_accounts_cannot_sign_in_to_the_admin_panel(): void
    {
        $viewer = User::factory()->create();

        $this->post(route('admin.login.store'), [
            'email' => $viewer->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_sign_in_and_save_chart_data(): void
    {
        $password = 'Bawaslu-Lampung-2026!';
        $admin = User::factory()->admin()->create([
            'password' => $password,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => $password,
        ])->assertRedirect(route('admin.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.index'))->assertOk()->assertSee('Kelola Konten');
        $this->get(route('admin.content.home'))->assertOk()->assertSee('Edit Beranda');
        $this->get(route('admin.content.page', 'jdih'))
            ->assertOk()
            ->assertSee('data-admin-page-preview', false)
            ->assertSee('data-chart-upload', false)
            ->assertSee('data-chart-type', false)
            ->assertSee('Unduh template');

        $page = Dashboard::homepage()->findPage('jdih');
        $this->assertNotNull($page);
        $blocks = [];

        foreach ($page['blocks'] as $index => $block) {
            if ($block['type'] !== 'chart') {
                $blocks[$index] = ['body' => $block['body']];

                continue;
            }

            $blocks[$index] = [
                'title' => $block['title'],
                'chartType' => $block['chartType'],
                'data' => $index === 0
                    ? json_encode(['columns' => ['Kategori', 'Jumlah'], 'rows' => [['Lampung Tengah', 25], ['Metro', 12]]])
                    : '',
            ];
        }

        $this->put(route('admin.content.page.update', 'jdih'), [
            'navigationName' => 'Dokumen JDIH',
            'category' => 'Informasi Hukum',
            'categoryDescription' => 'Akses dokumentasi dan informasi publik.',
            'title' => $page['title'],
            'metrics' => implode("\n", $page['metrics']),
            'blocks' => $blocks,
        ])->assertRedirect(route('admin.content.page', 'jdih'));

        $stored = DashboardContent::query()->find(1)->content['pages']['jdih']['blocks'][0];
        $this->assertSame([['Lampung Tengah', 25], ['Metro', 12]], $stored['rows']);

        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_can_update_homepage_content(): void
    {
        $admin = User::factory()->admin()->create();
        $dashboard = Dashboard::homepage();
        $commissioners = [];

        foreach ($dashboard->commissioners as $index => $commissioner) {
            $commissioners[$index] = [
                'name' => $index === 0 ? 'Nama Pimpinan Baru' : $commissioner['name'],
                'role' => $commissioner['role'],
                'assignments' => implode("\n", $commissioner['assignments'] ?? []),
            ];
        }

        $this->actingAs($admin)
            ->put(route('admin.content.home.update'), [
                'title' => 'Satu Data Bawaslu Lampung',
                'subtitle' => 'Portal data terbaru',
                'posterLabel' => 'DATA TERBARU',
                'posterTitle' => 'BAWASLU LAMPUNG',
                'sectionTitle' => 'JAJARAN PIMPINAN',
                'commissioners' => $commissioners,
                'secretariat' => $dashboard->secretariat,
                'taskRoles' => implode("\n", $dashboard->taskRoles),
                'divisions' => implode("\n", $dashboard->divisions),
                'quickLinks' => implode("\n", $dashboard->quickLinks),
            ])
            ->assertRedirect(route('admin.content.home'));

        $this->get(route('home'))
            ->assertSee('DATA TERBARU')
            ->assertSee('BAWASLU LAMPUNG')
            ->assertSee('Nama Pimpinan Baru');
    }

    public function test_admin_can_replace_commissioner_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $dashboard = Dashboard::homepage();
        $commissioners = [];

        foreach ($dashboard->commissioners as $commissioner) {
            $commissioners[] = [
                'name' => $commissioner['name'],
                'role' => $commissioner['role'],
                'assignments' => implode("\n", $commissioner['assignments'] ?? []),
            ];
        }

        $form = [
            'title' => $dashboard->title,
            'subtitle' => $dashboard->subtitle,
            'posterLabel' => $dashboard->posterLabel,
            'posterTitle' => $dashboard->posterTitle,
            'sectionTitle' => $dashboard->sectionTitle,
            'commissioners' => $commissioners,
            'secretariat' => [
                'name' => $dashboard->secretariat['name'],
                'role' => $dashboard->secretariat['role'],
            ],
            'taskRoles' => implode("\n", $dashboard->taskRoles),
            'divisions' => implode("\n", $dashboard->divisions),
            'quickLinks' => implode("\n", $dashboard->quickLinks),
        ];

        $form['commissioners'][0]['photo'] = UploadedFile::fake()->image('pimpinan.jpg');
        $form['secretariat']['photo'] = UploadedFile::fake()->image('sekretariat.jpg');

        $this->actingAs($admin)
            ->put(route('admin.content.home.update'), $form)
            ->assertRedirect(route('admin.content.home'));

        $commissionerPhotoPath = Dashboard::homepage()->commissioners[0]['photo'];
        $secretariatPhotoPath = Dashboard::homepage()->secretariat['photo'];
        $this->assertIsString($commissionerPhotoPath);
        $this->assertIsString($secretariatPhotoPath);
        Storage::disk('public')->assertExists($commissionerPhotoPath);
        Storage::disk('public')->assertExists($secretariatPhotoPath);

        $this->get(route('home'))
            ->assertSee(asset('storage/'.$commissionerPhotoPath), false)
            ->assertSee(asset('storage/'.$secretariatPhotoPath), false);

        unset($form['commissioners'][0]['photo'], $form['secretariat']['photo']);
        $form['commissioners'][0]['photo'] = UploadedFile::fake()->image('pimpinan-baru.jpg');

        $this->put(route('admin.content.home.update'), $form)
            ->assertRedirect(route('admin.content.home'));

        $replacementPhotoPath = Dashboard::homepage()->commissioners[0]['photo'];
        $this->assertIsString($replacementPhotoPath);
        Storage::disk('public')->assertMissing($commissionerPhotoPath);
        Storage::disk('public')->assertExists($replacementPhotoPath);
        Storage::disk('public')->assertExists($secretariatPhotoPath);

        $this->get(route('admin.content.home'))
            ->assertDontSee('Hapus foto')
            ->assertDontSee('name="commissioners[0][removePhoto]"', false)
            ->assertDontSee('name="secretariat[removePhoto]"', false);
    }
}
