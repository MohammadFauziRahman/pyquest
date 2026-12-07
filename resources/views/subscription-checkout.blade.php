<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout – PyQuest</title>
    <link rel="stylesheet" href="{{ asset('css/pyquest.css') }}">
</head>
<body>
<main class="pq-section pq-section-soft" style="min-height:100vh">
    <div class="pq-container" style="max-width:680px">
        <div class="pq-checkout-card">
            @if (session('error'))
                <div class="pq-alert pq-alert-error">{{ session('error') }}</div>
            @endif
            <span class="pq-eyebrow">CHECKOUT LANGGANAN</span>
            <h1>Paket {{ $planName }}</h1>
            <p>{{ $checkout['billing_cycle'] === 'yearly' ? 'Siklus tahunan · 12 bulan' : 'Siklus bulanan · 1 bulan' }}</p>
            <div class="pq-checkout-total">
                <span>Total pembayaran</span>
                <strong>Rp{{ number_format($checkout['amount'], 0, ',', '.') }}</strong>
            </div>

            <form method="POST" action="{{ route('paket.payment') }}" class="pq-checkout-form">
                @csrf
                <input type="hidden" name="plan" value="{{ $checkout['plan'] }}">
                <input type="hidden" name="billing_cycle" value="{{ $checkout['billing_cycle'] }}">
                <label for="payment_method">Metode Pembayaran</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="qris">QRIS</option>
                    <option value="e-wallet">E-Wallet (GoPay)</option>
                    <option value="virtual-account">Virtual Account (BCA)</option>
                </select>
                <div class="pq-demo-payment-note">
                    Pembayaran diproses melalui Midtrans Sandbox. Pilihan metode akan dibatasi sesuai opsi di atas; transaksi Sandbox tidak memotong uang sungguhan.
                </div>
                @unless ($midtransConfigured)
                    <div class="pq-alert pq-alert-error">
                        Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env terlebih dahulu.
                    </div>
                @endunless
                <button type="submit" class="pq-btn pq-btn-primary pq-btn-block" @disabled(! $midtransConfigured)>Lanjutkan ke Pembayaran</button>
            </form>
            <a href="{{ route('paket') }}" class="pq-btn pq-btn-ghost pq-btn-block">Batalkan</a>
        </div>
    </div>
</main>
</body>
</html>
