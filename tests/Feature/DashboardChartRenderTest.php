<?php

namespace Tests\Feature;

use App\Models\Dashboard;
use App\Models\DashboardContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardChartRenderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<int, array<string, mixed>>  $blockOverrides
     */
    private function seedJdih(array $blockOverrides): void
    {
        $content = Dashboard::homepage()->toArray();

        foreach ($blockOverrides as $index => $override) {
            $content['pages']['jdih']['blocks'][$index] = array_merge(
                $content['pages']['jdih']['blocks'][$index],
                $override,
            );
        }

        DashboardContent::query()->create(['content' => $content]);
    }

    public function test_chart_block_renders_canvas_with_data(): void
    {
        $this->seedJdih([
            0 => ['chartType' => 'bar', 'columns' => ['Kategori', 'Jumlah'], 'rows' => [['Metro', 25], ['Bandar Lampung', 40]]],
        ]);

        $this->get(route('dashboard.page', 'jdih'))
            ->assertOk()
            ->assertSee('data-chart', false)
            ->assertSee('<canvas', false);
    }

    public function test_table_block_renders_full_table(): void
    {
        $this->seedJdih([
            4 => ['chartType' => 'table', 'columns' => ['Wilayah', 'Berlaku', 'Tidak Berlaku'], 'rows' => [['Metro', 3, 1]]],
        ]);

        $this->get(route('dashboard.page', 'jdih'))
            ->assertOk()
            ->assertSee('report-data-table', false)
            ->assertSee('Wilayah')
            ->assertSee('Tidak Berlaku')
            ->assertSee('Metro');
    }

    public function test_empty_chart_renders_placeholder(): void
    {
        $this->seedJdih([
            0 => ['chartType' => 'bar', 'columns' => ['Kategori', 'Jumlah'], 'rows' => []],
        ]);

        $this->get(route('dashboard.page', 'jdih'))
            ->assertOk()
            ->assertSee('Error Konfigurasi Set Data');
    }
}
