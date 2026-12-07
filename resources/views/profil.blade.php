@extends('layouts.app')

@section('title', 'Profil – PyQuest')
@section('crumb', 'PYQUEST / PROFIL')
@section('topbar_title', 'Profil Pelajar')

@section('content')
@php
    $user = auth()->user();
    $parts = explode(' ', trim($user->name));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
@endphp

{{-- Header --}}
<section class="pq-greeting-row">
    <div>
        <span class="pq-eyebrow pq-eyebrow-dash">YOUR LEARNING IDENTITY</span>
        <h1>Profil Pelajar.</h1>
        <p>Setiap langkah belajar membentuk pemahaman algoritmamu.</p>
    </div>
    <span class="pq-room-pill">PLAYER PROFILE</span>
</section>

{{-- Hero Profile Card (Royal Cobalt) --}}
<section class="pq-prof-hero">
    <div class="pq-prof-left">
        <span class="pq-prof-avatar">{{ $initials }}</span>
        <div>
            <span class="pq-banner-pill">PELAJAR PYQUEST</span>
            <h2>{{ $user->name }}</h2>
            <p class="pq-prof-email">{{ $user->email }}</p>
            <div class="pq-prof-meta">
                <span>Peringkat #1 Leaderboard</span>
                <span>Bergabung {{ $user->created_at?->format('M Y') ?? '2026' }}</span>
                <span>Paket {{ ucfirst($user->subscriptionPlan()) }}</span>
                @if ($pendingSubscription = $user->subscriptions()->where('status', 'pending')->latest()->first())
                    <span>Menunggu Pembayaran: {{ ucfirst($pendingSubscription->plan) }}</span>
                @endif
            </div>
            <div class="pq-prof-actions">
                <a href="{{ route('belajar') }}" class="pq-btn-white">Lanjut Belajar</a>
                <a href="{{ route('game') }}" class="pq-btn-glass">Main Game (+XP)</a>
                <a href="{{ route('paket') }}" class="pq-btn-glass">Kelola Paket</a>
                @if (isset($pendingSubscription) && $pendingSubscription->snap_token)
                    <a href="{{ route('paket.payment.show', $pendingSubscription) }}" class="pq-btn-glass">Lanjutkan Pembayaran</a>
                @endif
                @if ($user->activeSubscription)
                    <form method="POST" action="{{ route('paket.cancel') }}">
                        @csrf
                        <button type="submit" class="pq-btn-glass">Batalkan Langganan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="pq-prof-rank-card">
        <span class="pq-prof-rank-kicker">LEADERBOARD RANK</span>
        <div class="pq-prof-rank-circle">#1</div>
        <strong>Peringkat #1 Pelajar</strong>
        <small>{{ $totalXp }} XP TERKUMPUL</small>
        <a href="{{ route('leaderboard') }}" class="pq-btn-glass">Lihat Leaderboard →</a>
    </div>
</section>

{{-- 3 Kartu Statistik (Tanpa Streak & Tanpa Concept Collection) --}}
<section class="pq-stat-grid">
    <div class="pq-stat-card">
        <span class="pq-stat-ico"><img src="{{ asset('images/icon9.png') }}" alt="XP"></span>
        <div>
            <small>TOTAL EXPERIENCE</small>
            <strong>{{ $totalXp }} XP</strong>
            <span>Dari aktivitas belajar</span>
        </div>
    </div>
    <div class="pq-stat-card">
        <span class="pq-stat-ico"><img src="{{ asset('images/icon5.png') }}" alt="Leaderboard"></span>
        <div>
            <small>LEADERBOARD</small>
            <strong>#1</strong>
            <span>Peringkat aktif saat ini</span>
        </div>
    </div>
    <div class="pq-stat-card">
        <span class="pq-stat-ico"><img src="{{ asset('images/icon1.png') }}" alt="Materi"></span>
        <div>
            <small>KONSEP DIKUASAI</small>
            <strong>{{ $totalDone }} / {{ $totalSubmaterials }}</strong>
            <span>Submateri diselesaikan</span>
        </div>
    </div>
</section>

{{-- Perjalanan Belajarku & Target Berikutnya --}}
<section class="pq-two-col">
    <div class="pq-panel">
        <div class="pq-panel-head">
            <div>
                <span class="pq-eyebrow pq-eyebrow-dash">LEARNING JOURNEY</span>
                <h3>Perjalanan Belajarku</h3>
                <p>Perkembangan nyata dari setiap modul pembelajaran.</p>
            </div>
            <a href="{{ route('belajar') }}" class="pq-link-sm">Buka Modul →</a>
        </div>

        <div class="pq-journey-total">
            <div class="pq-journey-row">
                <strong>PROGRES KESELURUHAN</strong>
                <span class="is-pct">{{ $overallPercent }}%</span>
            </div>
            <div class="pq-xp-progress"><div class="pq-xp-bar"><span style="width: {{ $overallPercent }}%;"></span></div></div>
            <small>{{ $totalDone }} dari {{ $totalSubmaterials }} konsep algoritma selesai</small>
        </div>

        <div class="pq-journey-bars">
            @foreach ($modules as $mod)
                <div class="pq-jbar-item">
                    <div class="pq-jbar-head">
                        <span><strong>{{ $mod['num'] }}</strong> {{ $mod['title'] }}</span>
                        <span>{{ $mod['progress'] }}%</span>
                    </div>
                    <div class="pq-xp-progress"><div class="pq-xp-bar"><span style="width: {{ $mod['progress'] }}%;"></span></div></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pq-prof-side-col">
        <div class="pq-panel">
            <div class="pq-panel-head">
                <div>
                    <span class="pq-eyebrow pq-eyebrow-dash">NEXT MILESTONE</span>
                    <h3>Target Belajarmu Berikutnya</h3>
                    <p>Teruskan perjalananmu untuk menuntaskan seluruh modul algoritma.</p>
                </div>
            </div>

            <div class="pq-next-box">
                <small>SUBMATERI SELANJUTNYA</small>
                @if ($nextSub)
                    <strong>{{ $nextSub['code'] }} {{ $nextSub['title'] }}</strong>
                    <span>{{ $nextModuleTitle }}</span>
                @else
                    <strong>Semua Materi Selesai!</strong>
                    <span>Seluruh {{ $totalSubmaterials }} submateri telah dituntaskan</span>
                @endif
            </div>

            <a href="{{ $nextSub ? route('belajar.detail', $nextSub['slug']) : route('belajar') }}" class="pq-btn-primary pq-btn-full">Lanjutkan Belajar →</a>
        </div>

        <div class="pq-panel">
            <div class="pq-panel-head">
                <div>
                    <span class="pq-eyebrow pq-eyebrow-dash">ACCOUNT CENTER</span>
                    <h3>Pengaturan Akun</h3>
                    <p>Kelola informasi profil dan keamanan akunmu.</p>
                </div>
            </div>

            <div class="pq-acc-info-list">
                <button type="button" class="pq-acc-action-row" id="openProfileEditBtn">
                    <span class="pq-acc-action-ico">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <div>
                        <strong>Informasi Profil</strong>
                        <span>Ubah nama ({{ $user->name }}) dan email ({{ $user->email }})</span>
                    </div>
                    <span class="pq-acc-arrow">→</span>
                </button>
                <button type="button" class="pq-acc-action-row" id="openPasswordEditBtn">
                    <span class="pq-acc-action-ico">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <strong>Keamanan Akun</strong>
                        <span>Perbarui kata sandi akun</span>
                    </div>
                    <span class="pq-acc-arrow">→</span>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Modal Ubah Profil --}}
<div class="pq-modal-backdrop" id="profileEditModal" hidden>
    <div class="pq-modal-card" style="max-width: 440px;">
        <button type="button" class="pq-modal-close" id="closeProfileEditBtn">✕</button>
        <div class="pq-modal-head">
            <span class="pq-eyebrow pq-eyebrow-dash">ACCOUNT CENTER</span>
            <h3>Ubah Informasi Profil</h3>
            <p>Perbarui nama lengkap dan email @pyquest.id kamu.</p>
        </div>
        <form method="POST" action="{{ route('profil.update') }}" class="pq-prof-form">
            @csrf
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            <label>Email (@pyquest.id)</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <button type="submit" class="pq-btn-primary pq-btn-full">Simpan Perubahan</button>
        </form>
    </div>
</div>

{{-- Modal Ganti Kata Sandi --}}
<div class="pq-modal-backdrop" id="passwordEditModal" hidden>
    <div class="pq-modal-card" style="max-width: 440px;">
        <button type="button" class="pq-modal-close" id="closePasswordEditBtn">✕</button>
        <div class="pq-modal-head">
            <span class="pq-eyebrow pq-eyebrow-dash">KEAMANAN AKUN</span>
            <h3>Ganti Kata Sandi</h3>
            <p>Masukkan kata sandi saat ini dan kata sandi baru minimal 8 karakter.</p>
        </div>
        <form method="POST" action="{{ route('profil.password') }}" class="pq-prof-form">
            @csrf
            <label>Kata Sandi Saat Ini</label>
            <input type="password" name="current_password" required>
            <label>Kata Sandi Baru</label>
            <input type="password" name="password" required minlength="8">
            <label>Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required minlength="8">
            <button type="submit" class="pq-btn-primary pq-btn-full">Perbarui Kata Sandi</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pModal = document.getElementById('profileEditModal');
    const pwModal = document.getElementById('passwordEditModal');
    document.getElementById('openProfileEditBtn')?.addEventListener('click', () => { if (pModal) pModal.hidden = false; });
    document.getElementById('closeProfileEditBtn')?.addEventListener('click', () => { if (pModal) pModal.hidden = true; });
    document.getElementById('openPasswordEditBtn')?.addEventListener('click', () => { if (pwModal) pwModal.hidden = false; });
    document.getElementById('closePasswordEditBtn')?.addEventListener('click', () => { if (pwModal) pwModal.hidden = true; });
});
</script>
@endsection
