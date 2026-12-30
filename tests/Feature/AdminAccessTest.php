<?php

namespace Tests\Feature;

use App\Models\Dashboard;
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
            ->assertSee('data-preview-chart-dataset-input', false);

        $page = Dashboard::homepage()->findPage('jdih');
        $this->assertNotNull($page);
        $blocks = [];

        foreach ($page['blocks'] as $index => $block) {
            $blocks[$index] = $block['type'] === 'chart'
                ? [
                    'title' => $block['title'],
                    'dataset' => match ($index) {
                        0 => "Lampung Tengah | 25\nMetro | 12",
                        4 => 'SK berlaku | 9',
                        default => '',
                    },
                ]
                : ['body' => $block['body']];
        }

        $this->put(route('admin.content.page.update', 'jdih'), [
            'navigationName' => 'Dokumen JDIH',
            'category' => 'Informasi Hukum',
            'categoryDescription' => 'Akses dokumentasi dan informasi publik.',
            'title' => $page['title'],
            'metrics' => implode("\n", $page['metrics']),
            'blocks' => $blocks,
        ])->assertRedirect(route('admin.content.page', 'jdih'));

        $this->get(route('dashboard.page', 'jdih'))
            ->assertOk()
            ->assertSee('Informasi Hukum')
            ->assertSee('Dokumen JDIH')
            ->assertSee('Lampung Tengah')
            ->assertSee('report-bar-chart__track', false)
            ->assertSee('report-data-table', false)
            ->assertSee('25');

        $blocks[0]['dataset'] = 'Data tanpa nilai';

        $this->put(route('admin.content.page.update', 'jdih'), [
            'navigationName' => $page['name'],
            'category' => $page['category'],
            'categoryDescription' => 'Akses dokumentasi dan informasi publik.',
            'title' => $page['title'],
            'metrics' => implode("\n", $page['metrics']),
            'blocks' => $blocks,
        ])->assertSessionHasErrors('blocks.0.dataset');

        $this->get(route('dashboard.page', 'jdih'))
            ->assertSee('Lampung Tengah')
            ->assertDontSee('Data tanpa nilai');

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

    public function test_admin_can_replace_and_remove_a_commissioner_photo(): void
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

        unset($form['commissioners'][0]['photo']);
        $form['commissioners'][0]['removePhoto'] = '1';
        $form['secretariat']['removePhoto'] = '1';

        $this->put(route('admin.content.home.update'), $form)
            ->assertRedirect(route('admin.content.home'));

        Storage::disk('public')->assertMissing($replacementPhotoPath);
        Storage::disk('public')->assertMissing($secretariatPhotoPath);
        $this->assertNull(Dashboard::homepage()->commissioners[0]['photo']);
        $this->assertNull(Dashboard::homepage()->secretariat['photo']);
        $this->get(route('home'))
            ->assertSee('home-person--no-photo', false)
            ->assertDontSee(asset('storage/'.$replacementPhotoPath), false)
            ->assertDontSee(asset('storage/'.$secretariatPhotoPath), false);
        $this->get(route('admin.content.home'))
            ->assertDontSee('Foto dihapus');
    }
}
