<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Services\MidtransGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use UnexpectedValueException;

class SubscriptionController extends Controller
{
    private const PRICES = [
        'premium' => ['monthly' => 45000, 'yearly' => 450000],
        'pro' => ['monthly' => 75000, 'yearly' => 750000],
    ];

    public function index(): View
    {
        $plans = [
            'free' => [
                'name' => 'Gratis',
                'monthly' => 0,
                'yearly' => 0,
                'features' => ['Materi dasar', 'Visualisasi terbatas', 'Praktik terbatas', 'Game dasar', 'Kuis dan laporan dasar'],
            ],
            'premium' => [
                'name' => 'Premium',
                'monthly' => 45000,
                'yearly' => 450000,
                'features' => ['Semua visualisasi', 'Praktik Python lengkap', 'Semua game', 'Kuis dan laporan lengkap', 'Materi lanjutan terbatas'],
            ],
            'pro' => [
                'name' => 'Pro',
                'monthly' => 75000,
                'yearly' => 750000,
                'features' => ['Seluruh fitur Premium', 'Semua algoritma lanjutan', 'Materi eksklusif', 'Akses pembelajaran intensif', 'Prioritas materi baru'],
            ],
        ];

        return view('paket', [
            'plans' => $plans,
            'activePlan' => Auth::check() ? Auth::user()->subscriptionPlan() : 'free',
        ]);
    }

    public function checkout(Request $request, MidtransGateway $midtrans): RedirectResponse|View
    {
        $validated = $request->validate([
            'plan' => ['required', 'in:premium,pro'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $amount = self::PRICES[$validated['plan']][$validated['billing_cycle']];

        return view('subscription-checkout', [
            'checkout' => [
                'plan' => $validated['plan'],
                'billing_cycle' => $validated['billing_cycle'],
                'amount' => $amount,
            ],
            'planName' => ucfirst($validated['plan']),
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function createPayment(Request $request, MidtransGateway $midtrans): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'in:premium,pro'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'payment_method' => ['required', 'in:qris,e-wallet,virtual-account'],
        ]);

        if (! $midtrans->isConfigured()) {
            return redirect()->route('paket')->with('error', 'Pembayaran belum siap. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env.');
        }

        $user = Auth::user();
        $amount = self::PRICES[$validated['plan']][$validated['billing_cycle']];
        $invoice = 'PQ'.$user->id.now()->format('ymdHis').Str::upper(Str::random(6));

        $subscription = $user->subscriptions()->create([
            'plan' => $validated['plan'],
            'billing_cycle' => $validated['billing_cycle'],
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'payment_reference' => $invoice,
            'invoice_number' => $invoice,
            'amount' => $amount,
        ]);

        try {
            $transaction = $midtrans->createSnapTransaction($subscription);
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            $subscription->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);

            Log::error('Midtrans Snap transaction creation failed.', [
                'subscription_id' => $subscription->id,
                'exception' => $exception->getMessage(),
            ]);

            return redirect()->route('paket')->with('error', 'Midtrans tidak dapat membuat pembayaran. Periksa Sandbox API key dan coba lagi.');
        }

        $subscription->update([
            'snap_token' => $transaction['token'],
            'payment_url' => $transaction['redirect_url'],
        ]);

        return redirect()->route('paket.payment.show', $subscription);
    }

    public function showPayment(Subscription $subscription, MidtransGateway $midtrans): View
    {
        abort_unless($subscription->user_id === Auth::id(), 404);
        abort_unless(filled($subscription->snap_token), 404);

        return view('subscription-payment', [
            'subscription' => $subscription,
            'planName' => ucfirst($subscription->plan),
            'clientKey' => config('services.midtrans.client_key'),
            'snapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    public function paymentStatus(Subscription $subscription, MidtransGateway $midtrans): JsonResponse
    {
        abort_unless($subscription->user_id === Auth::id(), 404);

        if ($subscription->payment_status === 'paid') {
            return response()->json(['status' => 'paid']);
        }

        if ($subscription->status === 'cancelled' || $subscription->payment_status === 'failed') {
            return response()->json(['status' => 'failed']);
        }

        try {
            $transaction = $midtrans->getTransactionStatus((string) $subscription->invoice_number);
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Midtrans transaction status check failed.', [
                'subscription_id' => $subscription->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => 'pending',
                'message' => 'Status pembayaran belum dapat diperiksa. Coba lagi sebentar.',
            ], 503);
        }

        $orderIdMatches = hash_equals(
            (string) $subscription->invoice_number,
            (string) ($transaction['order_id'] ?? ''),
        );
        $amountMatches = is_numeric($transaction['gross_amount'] ?? null)
            && number_format((float) $transaction['gross_amount'], 2, '.', '') === number_format((float) $subscription->amount, 2, '.', '');

        if (! $orderIdMatches || ! $amountMatches) {
            Log::warning('Midtrans transaction status did not match the subscription.', [
                'subscription_id' => $subscription->id,
                'order_id_matches' => $orderIdMatches,
                'amount_matches' => $amountMatches,
            ]);

            return response()->json([
                'status' => 'pending',
                'message' => 'Detail pembayaran belum cocok dan belum dapat diverifikasi.',
            ], 422);
        }

        $transactionStatus = strtolower((string) ($transaction['transaction_status'] ?? ''));
        $isPaid = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && strtolower((string) ($transaction['fraud_status'] ?? '')) === 'accept');

        $subscription = DB::transaction(function () use ($subscription, $transaction, $transactionStatus, $isPaid): Subscription {
            $lockedSubscription = Subscription::query()->lockForUpdate()->findOrFail($subscription->id);

            if ($lockedSubscription->payment_status === 'paid') {
                return $lockedSubscription;
            }

            if ($isPaid) {
                $startsAt = now();
                $endsAt = $lockedSubscription->billing_cycle === 'yearly'
                    ? $startsAt->copy()->addYearNoOverflow()
                    : $startsAt->copy()->addMonthNoOverflow();

                $lockedSubscription->update([
                    'status' => 'active',
                    'payment_status' => 'paid',
                    'transaction_id' => $transaction['transaction_id'] ?? null,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
                $lockedSubscription->update([
                    'status' => 'cancelled',
                    'payment_status' => 'failed',
                    'transaction_id' => $transaction['transaction_id'] ?? null,
                ]);
            }

            return $lockedSubscription;
        });

        return response()->json([
            'status' => $subscription->payment_status === 'paid'
                ? 'paid'
                : ($subscription->status === 'cancelled' ? 'failed' : 'pending'),
        ]);
    }

    public function cancel(Request $request, ?Subscription $subscription = null): RedirectResponse
    {
        $user = Auth::user();
        $subscription ??= $user->activeSubscription;

        if ($subscription && $subscription->user_id === $user->id && $subscription->status === 'active') {
            $subscription->update(['status' => 'cancelled']);

            return redirect()->route('profil')->with('success', 'Langganan berhasil dibatalkan.');
        }

        return redirect()->route('profil')->with('error', 'Tidak ada langganan aktif yang dapat dibatalkan.');
    }
}
