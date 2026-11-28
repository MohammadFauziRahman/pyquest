@extends('layouts.app')

@section('title', 'Belajar – PyQuest')
@section('crumb', 'PYQUEST / BELAJAR')
@section('topbar_title', 'Katalog Modul Pembelajaran')

@section('content')
{{-- Hero Banner Belajar (Warna & Tekstur Sama dengan Dashboard) --}}
<section class="pq-hero-banner pq-hero-dark">
    <div class="pq-banner-copy">
        <span class="pq-banner-pill">JALUR BELAJAR ALGORITMA PYTHON</span>
        <h2>Petualangan Belajarmu,<br>Mulai dari Konsep yang Jelas.</h2>
        <p>
            Pilih materi yang ingin kamu kuasai. Selesaikan setiap submateri secara berurutan
            untuk membuka materi berikutnya dan mengumpulkan XP.
        </p>
        <div class="pq-banner-actions">
            <a href="#kurikulum" class="pq-btn-white">Mulai Belajar Sekarang</a>
        </div>
    </div>

    <div class="pq-banner-flow">
        <span class="pq-flow-title">ALUR PEMBELAJARAN</span>
        <div class="pq-flow-item">
            <span>1</span>
            <p><strong>Eksplorasi Konsep:</strong> Pahami materi &amp; simulasi visual.</p>
        </div>
        <div class="pq-flow-item">
            <span>2</span>
            <p><strong>Praktik &amp; Kuis:</strong> Uji kode Python &amp; jawab kuis.</p>
        </div>
        <div class="pq-flow-item">
            <span>3</span>
            <p><strong>Buka Materi:</strong> Selesaikan materi untuk lanjut.</p>
        </div>
    </div>
</section>

@php
    $totalModulesCount = count($modules);
    $modulePercent = $totalModulesCount > 0 ? (int) round(($modulesCompleted / $totalModulesCount) * 100) : 0;
@endphp

{{-- 3 Kartu Ringkasan Progres Belajar --}}
<section class="pq-stat-grid">
    <div class="pq-stat-card is-col">
        <div class="pq-stat-row">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon1.png') }}" alt="Progres"></span>
            <div class="pq-stat-fill">
                <small>PROGRES BELAJAR</small>
                <strong>{{ $totalDone }} / {{ $totalSubmaterials }} Submateri</strong>
            </div>
            <span class="pq-pct">{{ $overallPercent }}%</span>
        </div>
        <div class="pq-xp-progress"><div class="pq-xp-bar"><span style="width: {{ $overallPercent }}%;"></span></div></div>
        <span class="pq-stat-foot">{{ $totalDone }} dari {{ $totalSubmaterials }} materi telah kamu selesaikan.</span>
    </div>

    <div class="pq-stat-card is-col">
        <div class="pq-stat-row">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon5.png') }}" alt="Kuis"></span>
            <div class="pq-stat-fill">
                <small>MODUL TUNTAS</small>
                <strong>{{ $modulesCompleted }} / {{ $totalModulesCount }} Modul</strong>
            </div>
            <span class="pq-pct">{{ $modulePercent }}%</span>
        </div>
        <div class="pq-xp-progress"><div class="pq-xp-bar"><span style="width: {{ $modulePercent }}%;"></span></div></div>
        <span class="pq-stat-foot">Selesaikan seluruh submateri tiap modul untuk kuis tantangan.</span>
    </div>

    <div class="pq-stat-card is-col">
        <div class="pq-stat-row">
            <span class="pq-stat-ico"><img src="{{ asset('images/icon9.png') }}" alt="XP"></span>
            <div class="pq-stat-fill">
                <small>TOTAL PEROLEHAN XP</small>
                <strong>{{ $totalXp }} XP</strong>
            </div>
        </div>
        <span class="pq-stat-foot">XP terkumpul dari menyelesaikan submateri dan kuis pemahaman.</span>
    </div>
</section>

{{-- Daftar Modul Pembelajaran (Accordion + Sequential Unlock) --}}
<section id="kurikulum" class="pq-section-block">
    <div class="pq-explore-head">
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">KURIKULUM PEMBELAJARAN</span>
            <h3>Daftar Modul Algoritma PyQuest</h3>
            <p>Klik kelompok materi untuk membuka atau menutup daftar submateri. Selesaikan satu materi untuk membuka materi berikutnya.</p>
        </div>
        <span class="pq-pill-soft">{{ count($modules) }} Modul : {{ $totalSubmaterials }} Submateri</span>
    </div>

    <div class="pq-acc-list">
        @foreach ($modules as $idx => $mod)
            <div class="pq-acc-card">
                <button type="button" class="pq-acc-header js-acc-toggle">
                    <div class="pq-acc-left">
                        <span class="pq-acc-num">{{ $mod['num'] }}</span>
                        <div>
                            <div class="pq-acc-kicker-row">
                                <span class="pq-acc-code">{{ $mod['code'] }}</span>
                                <span class="pq-acc-pill">{{ $mod['done_count'] }} / {{ $mod['total_count'] }} Selesai</span>
                            </div>
                            <h4>{{ $mod['title'] }}</h4>
                            <p>{{ $mod['description'] }}</p>
                        </div>
                    </div>

                    <div class="pq-acc-right">
                        <div class="pq-acc-pct">
                            <strong>{{ $mod['progress'] }}%</strong>
                            <span>{{ $mod['done_count'] }}/{{ $mod['total_count'] }} {{ $mod['num'] === 'D' ? 'evaluasi' : 'materi' }}</span>
                        </div>
                        <span class="pq-acc-chev-box" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                        </span>
                    </div>
                </button>

                <div class="pq-acc-prog-line">
                    <span style="width: {{ $mod['progress'] }}%;"></span>
                </div>

                <div class="pq-acc-body">
                    <div class="pq-acc-subhead">
                        <span>{{ $mod['num'] === 'D' ? 'Daftar Evaluasi Akhir' : 'Daftar Submateri ' . $mod['code'] }}</span>
                        <small>{{ $mod['num'] === 'D' ? 'Terbuka setelah seluruh materi dan kuis A, B, dan C selesai.' : 'Selesaikan tiap submateri secara berurutan untuk membuka materi selanjutnya.' }}</small>
                    </div>

                    <div class="pq-submat-grid">
                        @foreach ($mod['learning_subs'] as $sub)
                            <div class="pq-submat-card {{ $sub['done'] ? 'is-done-card' : ($sub['unlocked'] ? 'is-open-card' : 'is-locked-card') }}">
                                <div class="pq-submat-top">
                                    <div class="pq-submat-id">
                                        <span class="pq-submat-code">{{ $sub['done'] ? '✓' : ($sub['unlocked'] ? $sub['code'] : '🔒') }}</span>
                                        <h5>{{ $sub['title'] }}</h5>
                                    </div>
                                    <span class="pq-submat-status {{ $sub['done'] ? 'is-done' : ($sub['unlocked'] ? 'is-active' : 'is-locked') }}">{{ $sub['status'] }}</span>
                                </div>
                                <p>{{ $sub['desc'] }}</p>
                                <div class="pq-submat-foot">
                                    <span>{{ $sub['done'] ? '✓ Submateri tuntas (+100 XP)' : ($sub['unlocked'] ? 'Siap Dipelajari' : 'Selesaikan materi sebelumnya') }}</span>
                                    @if ($sub['unlocked'])
                                        <a href="{{ route('belajar.detail', $sub['slug']) }}" class="pq-submat-btn {{ $sub['done'] ? 'is-outline' : 'is-primary' }}">
                                            {{ $sub['done'] ? '↻ Pelajari Lagi' : 'Buka Materi' }}
                                        </a>
                                    @else
                                        <span class="pq-submat-btn is-locked-btn">🔒 Terkunci</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (! empty($mod['exam_sub']))
                        <div class="pq-mod-challenge-box">
                            <div class="pq-mod-ch-left">
                                <span class="pq-mod-ch-ico">🏆</span>
                                <div>
                                    <strong>{{ $mod['exam_sub']['title'] }} : {{ $mod['title'] }}</strong>
                                    <span>{{ $mod['exam_sub']['desc'] }} (10 Soal • 10 Menit)</span>
                                </div>
                            </div>
                            @if ($mod['quiz_unlocked'])
                                <a href="{{ route('kuis.show', $mod['exam_sub']['slug']) }}" class="pq-submat-btn is-primary">
                                    {{ $mod['exam_sub']['done'] ? 'Lihat Hasil ' . $mod['exam_sub']['title'] : 'Buka ' . $mod['exam_sub']['title'] }}
                                </a>
                            @else
                                <span class="pq-mod-ch-lock">🔒 Selesaikan materi sebelumnya untuk membuka</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
