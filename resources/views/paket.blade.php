<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Langganan – PyQuest</title>
    <link rel="icon" type="image/png" href="{{ asset('images/LogoPyQuest.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pyquest.css') }}">
</head>
<body>
<main class="pq-section pq-section-soft" style="min-height:100vh">
    <div class="pq-container">
        <a href="{{ route('home') }}" class="pq-btn pq-btn-ghost" style="margin-bottom:24px">← Kembali</a>
        <div class="pq-section-head">
            <span class="pq-eyebrow">PILIH PAKET PYQUEST</span>
            <h2>Mulai Gratis atau Buka Akses Penuh</h2>
            <p>Harga tahunan Premium Rp450.000 dan Pro Rp750.000 sudah sesuai proposal proyek.</p>
        </div>

        @if (session('error'))
            <div class="pq-alert pq-alert-error">{{ session('error') }}</div>
        @endif

        <div class="pq-pricing-grid">
            @foreach ($plans as $key => $plan)
                <article class="pq-price-card {{ $key === 'premium' ? 'is-featured' : '' }}">
                    @if ($key === 'premium')
                        <span class="pq-price-popular">PALING POPULER</span>
                    @endif
                    <span class="pq-price-kicker">{{ $key === 'free' ? 'Paket Dasar' : 'Paket '.($key === 'pro' ? 'Intensif' : 'Pelajar') }}</span>
                    <h3>{{ $plan['name'] }}</h3>
                    <div class="pq-price-value">
                        <strong>{{ $plan['monthly'] === 0 ? 'Rp0' : 'Rp'.number_format($plan['monthly'], 0, ',', '.') }}</strong>
                        @if ($plan['monthly'] > 0)<span>/ bulan</span>@else<span>/ selamanya</span>@endif
                    </div>
                    @if ($plan['yearly'] > 0)
                        <small class="pq-price-save">Rp{{ number_format($plan['yearly'], 0, ',', '.') }}/tahun · hemat 16,7%</small>
                    @endif
                    <ul>
                        @foreach ($plan['features'] as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>

                    @if ($key === 'free')
                        @auth
                            <a href="{{ route('dashboard') }}" class="pq-btn pq-btn-outline pq-btn-block">Kembali Belajar</a>
                        @else
                            <a href="{{ route('home') }}" class="pq-btn pq-btn-outline pq-btn-block">Daftar Gratis</a>
                        @endauth
                    @elseif ($activePlan === $key)
                        <button type="button" class="pq-btn pq-btn-outline pq-btn-block" disabled>Paket Aktif</button>
                    @else
                        @auth
                            <form method="POST" action="{{ route('paket.checkout') }}" class="pq-plan-form">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $key }}">
                                <label>Siklus
                                    <select name="billing_cycle">
                                        <option value="monthly">Bulanan — Rp{{ number_format($plan['monthly'], 0, ',', '.') }}</option>
                                        <option value="yearly">Tahunan — Rp{{ number_format($plan['yearly'], 0, ',', '.') }}</option>
                                    </select>
                                </label>
                                <button type="submit" class="pq-btn {{ $key === 'premium' ? 'pq-btn-primary' : 'pq-btn-dark' }} pq-btn-block">Pilih {{ $plan['name'] }}</button>
                            </form>
                        @else
                            <a href="{{ route('home') }}" class="pq-btn pq-btn-primary pq-btn-block">Masuk untuk Berlangganan</a>
                        @endauth
                    @endif
                </article>
            @endforeach
        </div>
        <p class="pq-price-note">Sertifikat Rp100.000 terpisah. Lisensi lembaga mulai Rp1.500.000/tahun.</p>
    </div>
</main>
</body>
</html>
