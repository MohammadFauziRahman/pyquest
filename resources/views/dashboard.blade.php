@extends('layouts.app')

@section('title', 'Dashboard – PyQuest')
@section('crumb', 'PYQUEST / DASHBOARD')
@section('topbar_title', 'Ruang Belajar Algoritma')

@section('content')
@php
    $firstName = explode(' ', trim(auth()->user()->name))[0] ?: 'Pelajar';
@endphp

{{-- 1. GREETING & HERO BANNER --}}
<section class="pq-greeting-row">
    <div>
        <span class="pq-eyebrow pq-eyebrow-dash">LEARNING OVERVIEW</span>
        <h1>Selamat datang, {{ $firstName }} ✦</h1>
        <p>Mari lanjutkan perjalanan memahami algoritma Python secara terarah.</p>
    </div>
    <span class="pq-room-pill">Ruang belajarmu</span>
</section>

<section class="pq-hero-banner pq-hero-dark">
    <div class="pq-banner-copy">
        <span class="pq-banner-pill">✦ SELAMAT DATANG DI PYQUEST</span>
        <h2>
            Pahami logikanya.<br>
            <span class="pq-banner-white">Taklukkan algoritmanya.</span>
        </h2>
        <p>
            Eksplorasi, visualisasi, dan latihan yang disusun bertahap untuk membantumu
            memahami cara kerja algoritma Python, bukan sekadar menghafal kode.
        </p>
        <div class="pq-banner-actions">
            <a href="{{ route('belajar') }}" class="pq-btn-white">Mulai Belajar</a>
            <a href="#quick-concept-map" class="pq-btn-glass js-scroll-dash">Lihat Peta Konsep</a>
        </div>
    </div>

    <div class="pq-banner-art" aria-hidden="true">
        <div class="pq-tilted-showcase">
            <span class="pq-chip-float is-top">O(log n)</span>
            <div class="pq-tilted-inner">
                <img src="{{ asset('images/LogoPyQuest.png') }}" alt="PyQuest" class="pq-tilted-logo">
            </div>
            <span class="pq-chip-float is-bottom">def sort():</span>
        </div>
    </div>
</section>

{{-- 2. RINGKASAN PENCAPAIAN (XP Awal = 0) --}}
<section class="pq-section-block">
    <div class="pq-block-head">
        <h3>Ringkasan Pencapaian</h3>
        <span>Experience (XP) dihitung dari progres belajarmu</span>
    </div>

    <div class="pq-xp-card pq-xp-soft">
        <div class="pq-xp-top">
            <div class="pq-xp-left">
                <img src="{{ asset('images/icon11.png') }}" alt="XP" class="pq-xp-plain-ico">
                <div>
                    <span class="pq-xp-kicker">PENCAPAIAN BELAJAR</span>
                    <strong class="pq-xp-total">{{ $totalXp }} <small>XP TERKUMPUL</small></strong>
                    <span class="pq-xp-sub">{{ $totalDone }} dari {{ $totalSubmaterials }} submateri tuntas dipelajari</span>
                </div>
            </div>
            <div class="pq-xp-right">
                <div class="pq-rank-badge">
                    <span>PERINGKAT</span>
                    <strong>#1</strong>
                </div>
                <a href="{{ route('leaderboard') }}" class="pq-btn-primary">Papan Peringkat</a>
            </div>
        </div>

        <div class="pq-xp-sources">
            <span>Memahami Konsep <strong>+20 XP</strong></span>
            <span>Visualisasi <strong>+20 XP</strong></span>
            <span>Praktik Kode <strong>+30 XP</strong></span>
            <span>Tantangan Lulus <strong>+30 XP</strong></span>
            <span class="is-right">Total sempurna per materi: <strong>100 XP</strong></span>
        </div>
    </div>

    <div class="pq-stat-grid">
        <div class="pq-stat-card">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon5.png') }}" alt="Peringkat"></span>
            <div>
                <small>Peringkat</small>
                <strong>#1</strong>
                <span>Di Leaderboard Pelajar</span>
            </div>
        </div>
        <div class="pq-stat-card">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon9.png') }}" alt="Total XP"></span>
            <div>
                <small>Total XP</small>
                <strong>{{ $totalXp }}</strong>
                <span>Dari proses belajar submateri</span>
            </div>
        </div>
        <div class="pq-stat-card">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon1.png') }}" alt="Submateri"></span>
            <div>
                <small>Submateri Tuntas</small>
                <strong>{{ $totalDone }} / {{ $totalSubmaterials }}</strong>
                <span>Tahap belajar selesai</span>
            </div>
        </div>
    </div>
</section>

{{-- 3. PERJALANAN BELAJARMU & PETA KONSEP SINGKAT --}}
<section class="pq-two-col">
    <div class="pq-panel" id="quick-concept-map">
        <div class="pq-panel-head">
            <div>
                <span class="pq-eyebrow pq-eyebrow-dash">YOUR LEARNING PATH</span>
                <h3>Perjalanan Belajarmu</h3>
                <p>Tiga modul utama, dipelajari sesuai tahapan kurikulum.</p>
            </div>
            <span class="pq-pill-soft">3 Modul</span>
        </div>

        <div class="pq-path-list pq-path-shell">
            @foreach ($learningPath as $item)
                <a href="{{ route('belajar') }}" class="pq-path-item pq-path-blue">
                    <span class="pq-path-num">{{ $item['num'] }}</span>
                    <div class="pq-path-info">
                        <strong>{{ $item['title'] }}</strong>
                        <span>{{ $item['meta'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pq-panel-note">
            Progres personal akan mencatat tiap submateri, praktik kode editor, dan kuis yang sudah selesai dipelajari.
        </div>
    </div>

    <div class="pq-panel" id="quick-concept-map">
        <div class="pq-panel-head">
            <div>
                <span class="pq-eyebrow pq-eyebrow-dash">QUICK CONCEPT MAP</span>
                <h3>Peta Konsep Singkat</h3>
                <p>Melihat hubungan antar kategori algoritma di PyQuest.</p>
            </div>
        </div>

        <div class="pq-concept-img-wrap">
            <img src="{{ asset('images/PetaKonsep.png') }}" alt="Peta Konsep Algoritma PyQuest" class="pq-concept-img">
        </div>
    </div>
</section>

{{-- 4. JELAJAHI MATERI PEMBELAJARAN --}}
<section class="pq-section-block">
    <div class="pq-explore-head">
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">EXPLORE ALGORITHMS</span>
            <h3>Jelajahi Materi Pembelajaran</h3>
            <p>Materi disusun berdasarkan modul pembelajaran algoritma Python.</p>
        </div>
        <span class="pq-pill-soft">3 Modul : 10 Submateri</span>
    </div>

    <div class="pq-modules-grid">
        @foreach ($exploreModules ?? $modules as $mod)
            <article class="pq-mod-card">
                <div class="pq-mod-visual">
                    <span class="pq-mod-badge">{{ $mod['code'] }}</span>
                    @if ($mod['visual'] === 'bars')
                        <div class="pq-mini-bars" aria-hidden="true">
                            <span style="height:24px;background:#0ea5e9"></span>
                            <span style="height:38px;background:#f59e0b"></span>
                            <span style="height:20px;background:#2563eb"></span>
                            <span style="height:44px;background:#10b981"></span>
                        </div>
                    @elseif ($mod['visual'] === 'search')
                        <div class="pq-mini-nodes" aria-hidden="true">
                            <span>3</span><span class="is-target">12</span><span>24</span>
                        </div>
                    @else
                        <svg width="96" height="44" viewBox="0 0 96 44" fill="none" aria-hidden="true">
                            <line x1="48" y1="10" x2="24" y2="34" stroke="#94a3b8" stroke-width="2"/>
                            <line x1="48" y1="10" x2="72" y2="34" stroke="#94a3b8" stroke-width="2"/>
                            <circle cx="48" cy="10" r="6" fill="#2563eb"/>
                            <circle cx="24" cy="34" r="5.5" fill="#10b981"/>
                            <circle cx="72" cy="34" r="5.5" fill="#f59e0b"/>
                        </svg>
                    @endif
                </div>

                <div class="pq-mod-body">
                    <span class="pq-mod-subcount">{{ $mod['subcount'] }}</span>
                    <h4>{{ $mod['title'] }}</h4>
                    <p>{{ $mod['description'] }}</p>

                    <div class="pq-mod-tags-wrap">
                        <span class="pq-mod-tags-label">Topik di dalam materi:</span>
                        <div class="pq-mod-tags">
                            @foreach ($mod['tags'] as $tag)
                                <span>{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
