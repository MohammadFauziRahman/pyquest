@extends('layouts.app')

@section('title', 'Game Edukasi – PyQuest')
@section('crumb', 'PYQUEST / GAME')
@section('topbar_title', 'Game Edukasi Algoritma')

@section('content')
<section class="pq-hero-banner pq-hero-dark">
    <div class="pq-banner-copy">
        <span class="pq-banner-pill">GAMIFIKASI ALGORITMA PYTHON</span>
        <h2>Belajar Sambil Bermain,<br>Asah Logika Lebih Cepat.</h2>
        <p>
            Pilih permainan edukasi sesuai algoritma yang sedang kamu pelajari atau langsung coba
            tantangan <strong>Urutkan Angka!</strong> di bawah ini.
        </p>
        <div class="pq-banner-actions">
            <a href="{{ route('game.play', 'sorting-challenge') }}" class="pq-btn-white">Mainkan Sekarang</a>
        </div>
    </div>

    <div class="pq-banner-art">
        <div class="pq-tilted-showcase">
            <span class="pq-chip-float is-top">O(log n)</span>
            <div class="pq-tilted-inner">
                <img src="{{ asset('images/LogoPyQuest.png') }}" alt="Logo PyQuest" class="pq-tilted-logo">
            </div>
            <span class="pq-chip-float is-bottom">def sort():</span>
        </div>
    </div>
</section>

{{-- Daftar 6 Game Edukasi --}}
<section class="pq-section-block">
    <div class="pq-explore-head">
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">KOLEKSI PERMAINAN</span>
            <h3>Enam Game Edukasi PyQuest</h3>
            <p>Pilih permainan untuk langsung masuk ke arena interaktif dan mengasah logika algoritmamu.</p>
        </div>
        <span class="pq-pill-soft">6 Game Interaktif</span>
    </div>

    <div class="pq-games-grid">
        @foreach ($games as $game)
            <article class="pq-game-card">
                <div class="pq-game-card-top">
                    <span class="pq-game-ico"><img src="{{ asset($game['image']) }}" alt="{{ $game['title'] }}"></span>
                    <span class="pq-pill-soft">{{ $game['tag'] }}</span>
                </div>
                <h4>{{ $game['title'] }}</h4>
                <p>{{ $game['desc'] }}</p>
                <a href="{{ route('game.play', $game['slug']) }}" class="pq-mod-action">Mainkan Game →</a>
            </article>
        @endforeach
    </div>
</section>
@endsection
