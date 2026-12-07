<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pembayaran – PyQuest</title>
    <link rel="stylesheet" href="{{ asset('css/pyquest.css') }}">
    @if ($subscription->payment_status === 'pending')
        <script type="text/javascript" src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endif
</head>
<body>
<main class="pq-section pq-section-soft" style="min-height:100vh">
    <div class="pq-container" style="max-width:760px">
        <div class="pq-checkout-card">
            <span class="pq-eyebrow">INVOICE PEMBAYARAN</span>
            <h1>Bayar Paket {{ $planName }}</h1>
            <p>Nomor invoice: <strong>{{ $subscription->invoice_number }}</strong></p>

            <div class="pq-checkout-total">
                <span>Total pembayaran</span>
                <strong>Rp{{ number_format($subscription->amount, 0, ',', '.') }}</strong>
            </div>

            @if ($subscription->payment_status === 'paid')
                <div class="pq-payment-status">
                    <span class="pq-payment-status-dot"></span>
                    <div>
                        <strong>Pembayaran berhasil</strong>
                        <p>Paket {{ $planName }} sudah aktif.</p>
                    </div>
                </div>
            @elseif ($subscription->payment_status === 'failed' || $subscription->status === 'cancelled')
                <div class="pq-alert pq-alert-error">
                    Pembayaran ini gagal atau sudah ditutup. Silakan buat transaksi baru dari halaman paket.
                </div>
            @else
                <div class="pq-payment-instruction">
                    <div>
                        <h3>Bayar melalui Midtrans Sandbox</h3>
                        <p>
                            Metode:
                            {{ match ($subscription->payment_method) {
                                'qris' => 'QRIS',
                                'e-wallet' => 'GoPay',
                                'virtual-account' => 'BCA Virtual Account',
                                default => 'Midtrans',
                            } }}
                        </p>
                        <small>Mode Sandbox: transaksi pengujian, bukan pembayaran uang sungguhan.</small>
                    </div>
                </div>

                <div class="pq-payment-status" aria-live="polite">
                    <span class="pq-payment-status-dot"></span>
                    <div>
                        <strong id="payment-status-title">Menunggu pembayaran</strong>
                        <p id="payment-status-message">Selesaikan pembayaran di jendela Midtrans. Paket aktif setelah status pembayaran terverifikasi.</p>
                    </div>
                </div>

                <button id="pay-button" type="button" class="pq-btn pq-btn-primary pq-btn-block">Bayar Sekarang</button>
                <button id="check-status-button" type="button" class="pq-btn pq-btn-ghost pq-btn-block" style="margin-top:10px">Periksa Status Pembayaran</button>
            @endif

            <a href="{{ route('profil') }}" class="pq-btn pq-btn-ghost pq-btn-block" style="margin-top:10px">Kembali ke Profil</a>
        </div>
    </div>
</main>
@if ($subscription->payment_status === 'pending' && $subscription->status === 'pending')
    <script>
        const paymentToken = @json($subscription->snap_token);
        const statusUrl = @json(route('paket.payment.status', $subscription));
        const payButton = document.getElementById('pay-button');
        const checkStatusButton = document.getElementById('check-status-button');
        const statusTitle = document.getElementById('payment-status-title');
        const statusMessage = document.getElementById('payment-status-message');

        async function checkPaymentStatus() {
            statusMessage.textContent = 'Memeriksa status pembayaran dengan Midtrans...';

            try {
                const response = await fetch(statusUrl, {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store'
                });
                const result = await response.json();

                if (result.status === 'paid') {
                    statusTitle.textContent = 'Pembayaran berhasil';
                    statusMessage.textContent = 'Paket sudah aktif. Silakan kembali ke profil.';
                    payButton.disabled = true;
                    checkStatusButton.disabled = true;
                    return 'paid';
                }

                if (result.status === 'failed') {
                    statusTitle.textContent = 'Pembayaran gagal';
                    statusMessage.textContent = 'Silakan kembali ke halaman paket dan buat transaksi baru.';
                    payButton.disabled = true;
                    checkStatusButton.disabled = true;
                    return 'failed';
                }

                statusTitle.textContent = 'Menunggu pembayaran';
                statusMessage.textContent = result.message || 'Pembayaran belum terkonfirmasi. Anda dapat memeriksa kembali beberapa saat lagi.';
                return 'pending';
            } catch {
                statusMessage.textContent = 'Status belum dapat diperiksa. Pastikan koneksi internet aktif lalu coba lagi.';
                return 'pending';
            }
        }

        async function pollPaymentStatus(attempt = 0) {
            const status = await checkPaymentStatus();

            if (status === 'pending' && attempt < 9) {
                window.setTimeout(() => pollPaymentStatus(attempt + 1), 3000);
            }
        }

        payButton.addEventListener('click', () => {
            if (!window.snap) {
                statusMessage.textContent = 'Halaman pembayaran Midtrans belum termuat. Muat ulang halaman lalu coba lagi.';
                return;
            }

            window.snap.pay(paymentToken, {
                onSuccess: () => pollPaymentStatus(),
                onPending: () => pollPaymentStatus(),
                onError: () => {
                    statusTitle.textContent = 'Pembayaran belum berhasil';
                    statusMessage.textContent = 'Periksa detail pembayaran atau coba kembali.';
                    pollPaymentStatus();
                },
                onClose: () => pollPaymentStatus()
            });
        });

        checkStatusButton.addEventListener('click', () => pollPaymentStatus());
    </script>
@endif
</body>
</html>
