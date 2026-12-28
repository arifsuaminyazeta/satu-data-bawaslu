@extends('layouts.app')

@section('title', $dashboard->title)

@section('content')
    <section class="report-canvas report-canvas--home" aria-label="Beranda Satu Data Bawaslu Provinsi Lampung">
        <div class="home-poster">
            <img class="home-poster__background" src="{{ asset('images/bawaslu/poster-background.webp') }}" alt="">
            <h1 class="home-poster__title"><span>SATU DATA</span><strong>BAWASLU PROVINSI LAMPUNG</strong></h1>
            <p class="home-poster__subtitle">{{ strtoupper($dashboard->subtitle) }}</p>
            <h2 class="home-poster__section-title">PIMPINAN DAN SEKRETARIAT</h2>

            <div class="home-poster__people">
                @foreach ($people as $index => $person)
                    <article class="home-person">
                        <img src="{{ asset('images/bawaslu/commissioner-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT).'.webp') }}" alt="" class="home-person__image">
                        <div class="home-person__copy">
                            <h3>{{ $person['name'] }}</h3>
                            <p class="home-person__role">({{ strtoupper($person['role']) }})</p>
                            @foreach (($person['assignments'] ?? []) as $assignment)
                                <p class="home-person__assignment">{{ $assignment }}</p>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>

            <nav class="home-poster__quick-links" aria-label="Informasi kelembagaan">
                @foreach ($dashboard->quickLinks as $link)
                    <span class="home-poster__quick-link">
                        <span class="home-poster__quick-icon" aria-hidden="true"></span>
                        <span>{{ $link }}</span>
                        <span class="home-poster__quick-arrow" aria-hidden="true"></span>
                    </span>
                @endforeach
            </nav>
        </div>
    </section>
@endsection
