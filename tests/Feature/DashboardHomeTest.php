<?php

namespace Tests\Feature;

use App\Models\Dashboard;
use Tests\TestCase;

class DashboardHomeTest extends TestCase
{
    public function test_homepage_displays_the_poster_and_all_dashboard_navigation(): void
    {
        $dashboard = Dashboard::homepage();
        $response = $this->get('/')
            ->assertOk()
            ->assertViewIs('dashboard.index')
            ->assertSee('SATU DATA BAWASLU PROVINSI LAMPUNG')
            ->assertSee('Iskardo P. Panggar, S.H., M.H.')
            ->assertSee('Drs. Achmad Sutiono, M.I.P.')
            ->assertSee('Akun Media Sosial Bawaslu se-Provinsi Lampung')
            ->assertSee('images/bawaslu/poster-background.webp')
            ->assertSee(route('dashboard.page', 'sengketa-pemilihan'));

        $response->assertViewHas('dashboard', fn (Dashboard $viewDashboard): bool => $viewDashboard->pageCount() === 17);
    }

    public function test_data_page_matches_its_report_heading_and_charts(): void
    {
        $this->get(route('dashboard.page', 'jdih'))
            ->assertOk()
            ->assertViewIs('dashboard.page')
            ->assertSee('JDIH BAWASLU SE-PROVINSI LAMPUNG')
            ->assertSee('Jumlah SK JDIH Berdasarkan Keterangan')
            ->assertSee('Error Konfigurasi Set Data')
            ->assertSee('Data JDIH');
    }

    public function test_mobile_navigation_has_a_toggleable_sidebar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="report-navigation-toggle"', false)
            ->assertSee('aria-controls="report-sidebar"', false)
            ->assertSee('id="report-sidebar"', false)
            ->assertSee('class="report-sidebar__backdrop"', false);
    }

    public function test_all_seventeen_report_pages_are_available_and_unknown_data_returns_not_found(): void
    {
        $dashboard = Dashboard::homepage();

        $this->assertCount(17, $dashboard->navigationPages());

        foreach ($dashboard->navigationPages() as $page) {
            $this->get(route('dashboard.page', $page['slug']))->assertOk();
        }

        $this->get(route('dashboard.page', 'not-a-dashboard-page'))
            ->assertNotFound();
    }
}
