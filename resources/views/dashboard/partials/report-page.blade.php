@php($isAdminPreview = $isAdminPreview ?? false)

<section class="report-canvas report-canvas--data {{ $isAdminPreview ? 'admin-page-preview' : '' }}" aria-labelledby="report-title" @if ($isAdminPreview) data-admin-page-preview @endif>
    <header class="report-page-heading">
        <span class="report-page-heading__eyebrow" data-preview-category>{{ $page['category'] }}</span>
        <h1 id="report-title" data-preview-title>{{ $page['title'] }}</h1>
    </header>

    @if ($page['metrics'] !== [] || $isAdminPreview)
        <div class="report-metrics report-metrics--{{ count($page['metrics']) === 1 ? 'single' : (count($page['metrics']) === 2 ? 'double' : 'triple') }}" data-preview-metrics-container aria-label="Ringkasan data" @if ($page['metrics'] === []) hidden @endif>
            @foreach ($page['metrics'] as $metric)
                <article class="report-metric">
                    <h2 data-preview-metric-label>{{ $metric }}</h2>
                    <a href="#visualisasi" class="report-metric__detail">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.4 6.3a5.2 5.2 0 0 0-6.7 6.7l-4 4a2.1 2.1 0 1 0 3 3l4-4a5.2 5.2 0 0 0 6.7-6.7l-3.2 3.2-3-3 3.2-3.2Z" fill="currentColor"/><path d="m14.5 9.5 3 3" stroke="#fff" stroke-width="1.2" stroke-linecap="round"/></svg>
                        Lihat detail
                    </a>
                </article>
            @endforeach
        </div>
    @endif

    @if ($isAdminPreview)
        <template data-preview-metric-template>
            <article class="report-metric">
                <h2 data-preview-metric-label></h2>
                <a href="#visualisasi" class="report-metric__detail">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.4 6.3a5.2 5.2 0 0 0-6.7 6.7l-4 4a2.1 2.1 0 1 0 3 3l4-4a5.2 5.2 0 0 0 6.7-6.7l-3.2 3.2-3-3 3.2-3.2Z" fill="currentColor"/><path d="m14.5 9.5 3 3" stroke="#fff" stroke-width="1.2" stroke-linecap="round"/></svg>
                    Lihat detail
                </a>
            </article>
        </template>
    @endif

    <div class="report-blocks" id="visualisasi">
        @foreach ($page['blocks'] as $index => $block)
            @if ($block['type'] === 'note')
                <aside class="report-block report-block--note report-block--span-{{ $block['span'] }}" aria-label="Catatan" data-preview-block="{{ $index }}" data-preview-type="note">
                    <strong>Catatan:</strong> <span data-preview-note-body>{{ $block['body'] }}</span>
                </aside>
            @else
                <article class="report-block report-block--chart report-block--span-{{ $block['span'] }} report-block--{{ $block['size'] }} report-block--{{ $block['tone'] }}" id="chart-{{ $index }}" data-preview-block="{{ $index }}" data-preview-type="chart" data-preview-size="{{ $block['size'] }}">
                    <h2 class="report-block__title" data-preview-chart-title>{{ $block['title'] }}</h2>
                    @if (($block['data'] ?? []) !== [])
                        <div class="report-chart-data" data-preview-chart-content>
                            @if ($block['size'] === 'table')
                                <div class="report-data-table-wrap">
                                    <table class="report-data-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Kategori</th>
                                                <th scope="col">Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($block['data'] as $dataPoint)
                                                <tr>
                                                    <td>{{ $dataPoint['label'] }}</td>
                                                    <td>{{ number_format((float) $dataPoint['value'], fmod((float) $dataPoint['value'], 1) === 0.0 ? 0 : 2, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                @php($maximumValue = max(array_column($block['data'], 'value')))
                                <div class="report-bar-chart" role="img" aria-label="{{ $block['title'] }}">
                                    @foreach ($block['data'] as $dataPoint)
                                        <div class="report-bar-chart__item">
                                            <div class="report-bar-chart__label">
                                                <span>{{ $dataPoint['label'] }}</span>
                                                <strong>{{ number_format((float) $dataPoint['value'], fmod((float) $dataPoint['value'], 1) === 0.0 ? 0 : 2, ',', '.') }}</strong>
                                            </div>
                                            <div class="report-bar-chart__track" aria-hidden="true">
                                                <span style="width: {{ $maximumValue > 0 ? ($dataPoint['value'] / $maximumValue) * 100 : 0 }}%"></span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="report-chart-placeholder" data-preview-chart-content>
                            <div class="report-chart-placeholder__message">
                                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M19.2 7.4a7 7 0 0 0-9.1 9.1l-5.5 5.4a2.8 2.8 0 1 0 4 4l5.4-5.5a7 7 0 0 0 9.1-9.1l-4.3 4.3-4-4 4.4-4.2Z" fill="currentColor"/><path d="m18.8 11.2 4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <strong>Error Konfigurasi Set Data</strong>
                                <span>Data Studio tidak dapat terhubung ke set data Anda.</span>
                                <a href="#report-title">Lihat detail</a>
                            </div>
                        </div>
                    @endif
                    @if ($isAdminPreview)
                        <template data-preview-empty-template>
                            <div class="report-chart-placeholder">
                                <div class="report-chart-placeholder__message">
                                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M19.2 7.4a7 7 0 0 0-9.1 9.1l-5.5 5.4a2.8 2.8 0 1 0 4 4l5.4-5.5a7 7 0 0 0 9.1-9.1l-4.3 4.3-4-4 4.4-4.2Z" fill="currentColor"/><path d="m18.8 11.2 4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
                                    <strong>Error Konfigurasi Set Data</strong>
                                    <span>Data Studio tidak dapat terhubung ke set data Anda.</span>
                                    <a href="#report-title">Lihat detail</a>
                                </div>
                            </div>
                        </template>
                        <p class="admin-preview__warning" data-preview-warning hidden>Gunakan format Nama kategori | angka untuk menampilkan data grafik.</p>
                    @endif
                </article>
            @endif
        @endforeach
    </div>
</section>
