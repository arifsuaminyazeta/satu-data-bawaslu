<?php

namespace Tests\Feature;

use App\Models\Dashboard;
use App\Models\DashboardContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminChartDataTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function csv(string $contents): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'ds').'.csv';
        file_put_contents($path, $contents);

        return new UploadedFile($path, 'data.csv', 'text/csv', null, true);
    }

    /**
     * Build a valid update payload for the jdih page, overriding one chart block.
     *
     * @param  array<string, mixed>  $chartOverride
     * @return array<string, mixed>
     */
    private function pagePayload(array $chartOverride): array
    {
        $page = Dashboard::homepage()->findPage('jdih');
        $blocks = [];

        foreach ($page['blocks'] as $index => $block) {
            if ($block['type'] === 'chart') {
                $blocks[$index] = [
                    'title' => $block['title'],
                    'chartType' => $block['chartType'],
                    'data' => '',
                ];

                if ($index === 0) {
                    $blocks[$index] = array_merge($blocks[$index], $chartOverride);
                }
            } else {
                $blocks[$index] = ['body' => $block['body']];
            }
        }

        return [
            'navigationName' => $page['name'],
            'category' => $page['category'],
            'categoryDescription' => 'Akses dokumentasi dan informasi publik.',
            'title' => $page['title'],
            'metrics' => implode("\n", $page['metrics']),
            'blocks' => $blocks,
        ];
    }

    public function test_parse_endpoint_returns_columns_and_rows(): void
    {
        $this->actingAs($this->admin())
            ->post(
                route('admin.content.chart.parse', ['slug' => 'jdih', 'index' => 0]),
                ['file' => $this->csv("Kategori,Jumlah\nBandar Lampung,1200\nMetro,800\n")],
                ['Accept' => 'application/json'],
            )
            ->assertOk()
            ->assertJson([
                'columns' => ['Kategori', 'Jumlah'],
                'rows' => [['Bandar Lampung', 1200], ['Metro', 800]],
            ]);
    }

    public function test_parse_endpoint_rejects_bad_file(): void
    {
        $this->actingAs($this->admin())
            ->post(
                route('admin.content.chart.parse', ['slug' => 'jdih', 'index' => 0]),
                ['file' => $this->csv("Kategori,Jumlah\nMetro,abc\n")],
                ['Accept' => 'application/json'],
            )
            ->assertStatus(422);
    }

    public function test_parse_endpoint_requires_admin(): void
    {
        $this->post(route('admin.content.chart.parse', ['slug' => 'jdih', 'index' => 0]))
            ->assertRedirect(route('admin.login'));
    }

    public function test_update_page_saves_structured_chart_data(): void
    {
        $payload = $this->pagePayload([
            'chartType' => 'pie',
            'data' => json_encode(['columns' => ['Kategori', 'Jumlah'], 'rows' => [['Berlaku', 9], ['Tidak berlaku', 3]]]),
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.content.page.update', 'jdih'), $payload)
            ->assertRedirect(route('admin.content.page', 'jdih'));

        $block = DashboardContent::query()->find(1)->content['pages']['jdih']['blocks'][0];

        $this->assertSame('pie', $block['chartType']);
        $this->assertSame(['Kategori', 'Jumlah'], $block['columns']);
        $this->assertSame([['Berlaku', 9], ['Tidak berlaku', 3]], $block['rows']);
    }

    public function test_update_page_with_empty_data_keeps_chart_empty(): void
    {
        $payload = $this->pagePayload(['data' => '']);

        $this->actingAs($this->admin())
            ->put(route('admin.content.page.update', 'jdih'), $payload)
            ->assertRedirect(route('admin.content.page', 'jdih'));

        $block = DashboardContent::query()->find(1)->content['pages']['jdih']['blocks'][0];

        $this->assertSame([], $block['rows']);
    }

    public function test_update_page_rejects_invalid_dataset(): void
    {
        $payload = $this->pagePayload([
            'data' => json_encode(['columns' => ['Kategori', 'Jumlah'], 'rows' => [['Metro', 'bukan angka']]]),
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.content.page.update', 'jdih'), $payload)
            ->assertSessionHasErrors('blocks.0.data');
    }

    public function test_template_endpoint_downloads_csv(): void
    {
        $response = $this->actingAs($this->admin())
            ->get(route('admin.content.chart.template', ['slug' => 'jdih', 'index' => 0]));

        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('Kategori', $response->streamedContent());
    }
}
