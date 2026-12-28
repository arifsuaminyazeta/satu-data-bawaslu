@extends('layouts.app')

@section('title', $page['title'].' · '.$dashboard->title)

@section('content')
    <section class="report-canvas report-canvas--data" aria-labelledby="report-title">
        <header class="report-page-heading">
            <span class="report-page-heading__eyebrow">{{ $page['category'] }}</span>
            <h1 id="report-title">{{ $page['title'] }}</h1>
        </header>

        @if ($page['metrics'] !== [])
            <div class="report-metrics report-metrics--{{ count($page['metrics']) === 1 ? 'single' : (count($page['metrics']) === 2 ? 'double' : 'triple') }}" aria-label="Ringkasan data">
                @foreach ($page['metrics'] as $metric)
                    <article class="report-metric">
                        <h2>{{ $metric }}</h2>
                        <a href="#visualisasi" class="report-metric__detail">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.4 6.3a5.2 5.2 0 0 0-6.7 6.7l-4 4a2.1 2.1 0 1 0 3 3l4-4a5.2 5.2 0 0 0 6.7-6.7l-3.2 3.2-3-3 3.2-3.2Z" fill="currentColor"/><path d="m14.5 9.5 3 3" stroke="#fff" stroke-width="1.2" stroke-linecap="round"/></svg>
                            Lihat detail
                        </a>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="report-blocks" id="visualisasi">
            @foreach ($page['blocks'] as $index => $block)
                @if ($block['type'] === 'note')
                    <aside class="report-block report-block--note report-block--span-{{ $block['span'] }}" aria-label="Catatan">
                        <strong>Catatan:</strong> {{ $block['body'] }}
                    </aside>
                @else
                    <article class="report-block report-block--chart report-block--span-{{ $block['span'] }} report-block--{{ $block['size'] }} report-block--{{ $block['tone'] }}" id="chart-{{ $index }}">
                        <h2 class="report-block__title">{{ $block['title'] }}</h2>
                        <div class="report-chart-placeholder">
                            <div class="report-chart-placeholder__message">
                                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M19.2 7.4a7 7 0 0 0-9.1 9.1l-5.5 5.4a2.8 2.8 0 1 0 4 4l5.4-5.5a7 7 0 0 0 9.1-9.1l-4.3 4.3-4-4 4.4-4.2Z" fill="currentColor"/><path d="m18.8 11.2 4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <strong>Error Konfigurasi Set Data</strong>
                                <span>Data Studio tidak dapat terhubung ke set data Anda.</span>
                                <a href="#report-title">Lihat detail</a>
                            </div>
                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    </section>
@endsection
