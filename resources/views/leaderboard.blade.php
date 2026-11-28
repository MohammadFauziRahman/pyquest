@extends('layouts.app')

@section('title', 'Leaderboard – PyQuest')
@section('crumb', 'PYQUEST / LEADERBOARD')
@section('topbar_title', 'Papan Peringkat Experience')

@section('content')
@php
    $currentUser = auth()->user();
    $topThree = array_slice($leaderboard, 0, 3);
    $myRow = collect($leaderboard)->firstWhere('id', $currentUser->id);
@endphp

{{-- Hero Banner Leaderboard --}}
<section class="pq-lb-banner">
    <div>
        <span class="pq-pill-soft">PAPAN PERINGKAT PEMBELAJARAN</span>
        <h1>Leaderboard Experience (XP)</h1>
        <p>
            Experience dihitung dari setiap submateri yang kamu pelajari: pemahaman konsep,
            eksplorasi visualisasi, praktik Python, serta tantangan harian.
        </p>
    </div>

    <div class="pq-lb-rank-box">
        <span class="pq-lb-badge">#{{ $myRow['rank'] ?? 1 }}</span>
        <div>
            <small>PERINGKAT ANDA</small>
            <strong>{{ $myRow['xp'] ?? $totalXp }} XP</strong>
            <span>{{ $myRow['done'] ?? ($totalDone . ' / ' . $totalSubmaterials) }} submateri selesai</span>
        </div>
    </div>
</section>

{{-- 3 Teratas Pelajar --}}
<section class="pq-section-block">
    <div class="pq-block-head">
        <h3 class="pq-dash-section-title">Tiga Teratas Pelajar</h3>
        <span>Akumulasi XP tertinggi saat ini</span>
    </div>

    <div class="pq-podium-grid">
        @foreach ($topThree as $row)
            @php
                $isMe = $row['id'] === $currentUser->id;
            @endphp
            <div class="pq-podium-card {{ $isMe ? 'is-me' : '' }}">
                @if ($isMe)
                    <span class="pq-me-tag">Kamu</span>
                @endif
                <div class="pq-podium-top">
                    <span class="pq-leader-rank is-r{{ $row['rank'] }}">#{{ $row['rank'] }}</span>
                    <div>
                        <small>Juara {{ $row['rank'] }}</small>
                        <strong>{{ $row['name'] }}</strong>
                        <span>{{ $row['email'] }}</span>
                    </div>
                </div>

                <div class="pq-podium-stats">
                    <div>
                        <small>SUBMATERI SELESAI</small>
                        <strong>{{ $row['done'] }}</strong>
                    </div>
                    <div>
                        <small>TOTAL EXPERIENCE</small>
                        <strong class="is-blue">{{ $row['xp'] }} XP</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Daftar Peringkat Lengkap --}}
<section class="pq-panel">
    <div class="pq-panel-head">
        <div>
            <h3>Daftar Peringkat Lengkap</h3>
            <p>Total {{ count($leaderboard) }} pelajar terdaftar di platform PyQuest</p>
        </div>
    </div>

    <div class="pq-table-wrap">
        <table class="pq-lb-table">
            <thead>
                <tr>
                    <th>POSISI</th>
                    <th>PELAJAR</th>
                    <th>SUBMATERI TUNTAS</th>
                    <th class="is-right">TOTAL EXPERIENCE (XP)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaderboard as $row)
                    @php
                        $isMe = $row['id'] === $currentUser->id;
                        $p = explode(' ', trim($row['name']));
                        $ini = strtoupper(substr($p[0], 0, 1) . (isset($p[1]) ? substr($p[1], 0, 1) : ''));
                    @endphp
                    <tr class="{{ $isMe ? 'is-me-row' : '' }}">
                        <td>
                            <span class="pq-leader-rank is-r{{ $row['rank'] }}">{{ $row['rank'] }}</span>
                        </td>
                        <td>
                            <div class="pq-tbl-user">
                                <span class="pq-tbl-avatar">{{ $ini }}</span>
                                <div>
                                    <strong>
                                        {{ $row['name'] }}
                                        @if ($isMe)
                                            <span class="pq-anda-pill">Anda</span>
                                        @endif
                                    </strong>
                                    <small>{{ $row['email'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="pq-done-chip">{{ $row['done'] }}</span></td>
                        <td class="is-right"><span class="pq-xp-chip">⚡ {{ $row['xp'] }} XP</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Cara Mengumpulkan XP --}}
<section class="pq-panel">
    <div class="pq-panel-head">
        <div>
            <h3>Cara Mengumpulkan Experience (XP)</h3>
            <p>Sistem menghitung XP murni dari capaian belajarmu di setiap submateri:</p>
        </div>
        <a href="{{ route('belajar') }}" class="pq-link-sm">Mulai Belajar Sekarang →</a>
    </div>

    <div class="pq-xp-guide-grid">
        <div class="pq-xp-guide-item">
            <strong>1. Memahami Konsep</strong>
            <span>Membaca materi hingga selesai</span>
            <b>+20 XP</b>
        </div>
        <div class="pq-xp-guide-item">
            <strong>2. Visualisasi Interaktif</strong>
            <span>Mencoba simulasi algoritma</span>
            <b>+20 XP</b>
        </div>
        <div class="pq-xp-guide-item">
            <strong>3. Praktik Kode Python</strong>
            <span>Menjalankan contoh kode</span>
            <b>+30 XP</b>
        </div>
        <div class="pq-xp-guide-item">
            <strong>4. Tantangan Lulus</strong>
            <span>Menjawab soal pemahaman</span>
            <b>+30 XP</b>
        </div>
    </div>
</section>
@endsection
