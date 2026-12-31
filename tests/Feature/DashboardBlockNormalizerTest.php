<?php

namespace Tests\Feature;

use App\Models\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardBlockNormalizerTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_shape_block_is_normalized(): void
    {
        $content = Dashboard::homepage()->toArray();
        $content['pages']['komisioner']['blocks'][0] = [
            'type' => 'chart',
            'title' => 'Contoh',
            'span' => 6,
            'size' => 'table',
            'tone' => 'cream',
            'data' => [['label' => 'A', 'value' => 5]],
        ];

        $block = Dashboard::fromArray($content)->findPage('komisioner')['blocks'][0];

        $this->assertSame('table', $block['chartType']);
        $this->assertSame(['Kategori', 'Jumlah'], $block['columns']);
        $this->assertSame([['A', 5]], $block['rows']);
    }

    public function test_old_non_table_block_defaults_to_bar(): void
    {
        $content = Dashboard::homepage()->toArray();
        $content['pages']['komisioner']['blocks'][0] = [
            'type' => 'chart',
            'title' => 'Contoh',
            'span' => 6,
            'size' => 'medium',
            'tone' => 'white',
            'data' => [['label' => 'A', 'value' => 5]],
        ];

        $block = Dashboard::fromArray($content)->findPage('komisioner')['blocks'][0];

        $this->assertSame('bar', $block['chartType']);
    }

    public function test_homepage_defaults_have_structured_keys(): void
    {
        $dashboard = Dashboard::homepage();

        foreach ($dashboard->navigationPages() as $navigation) {
            $page = $dashboard->findPage($navigation['slug']);

            foreach ($page['blocks'] as $block) {
                if (($block['type'] ?? null) !== 'chart') {
                    continue;
                }

                $this->assertArrayHasKey('chartType', $block);
                $this->assertArrayHasKey('columns', $block);
                $this->assertArrayHasKey('rows', $block);
            }
        }
    }
}
