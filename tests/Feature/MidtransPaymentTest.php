<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.midtrans.server_key', 'sandbox-server-key');
        config()->set('services.midtrans.client_key', 'sandbox-client-key');
        config()->set('services.midtrans.snap_base_url', 'https://app.sandbox.midtrans.com');
        config()->set('services.midtrans.api_base_url', 'https://api.sandbox.midtrans.com');
    }

    public function test_subscription_checkout_creates_midtrans_snap_payment_with_selected_method(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-snap-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-snap-token',
            ], 201),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('paket.payment'), [
                'plan' => 'premium',
                'billing_cycle' => 'monthly',
                'payment_method' => 'qris',
            ]);

        $subscription = $user->subscriptions()->firstOrFail();
        $response->assertRedirect(route('paket.payment.show', $subscription));

        $this->actingAs($user)
            ->get(route('paket.payment.show', $subscription))
            ->assertOk()
            ->assertSee('app.sandbox.midtrans.com/snap/snap.js')
            ->assertSee('sandbox-client-key')
            ->assertSee('Bayar Sekarang');

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'status' => 'pending',
            'payment_status' => 'pending',
            'snap_token' => 'sandbox-snap-token',
            'amount' => 45000,
        ]);
        $this->assertSame('free', $user->fresh()->subscriptionPlan());

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            && $request->data()['transaction_details']['order_id'] === $subscription->invoice_number
            && $request->data()['transaction_details']['gross_amount'] === 45000
            && $request->data()['enabled_payments'] === ['gopay']);
    }

    public function test_matching_settlement_activates_subscription_after_server_side_status_check(): void
    {
        $user = User::factory()->create();
        $subscription = $this->pendingSubscription($user);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'order_id' => $subscription->invoice_number,
                'gross_amount' => '45000.00',
                'transaction_id' => 'midtrans-transaction-id',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $this->actingAs($user)
            ->getJson(route('paket.payment.status', $subscription))
            ->assertOk()
            ->assertJson(['status' => 'paid']);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
            'payment_status' => 'paid',
            'transaction_id' => 'midtrans-transaction-id',
        ]);
        $this->assertSame('premium', $user->fresh()->subscriptionPlan());
    }

    public function test_status_check_does_not_activate_subscription_when_amount_does_not_match(): void
    {
        $user = User::factory()->create();
        $subscription = $this->pendingSubscription($user);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'order_id' => $subscription->invoice_number,
                'gross_amount' => '1.00',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $this->actingAs($user)
            ->getJson(route('paket.payment.status', $subscription))
            ->assertStatus(422)
            ->assertJson(['status' => 'pending']);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
        $this->assertSame('free', $user->fresh()->subscriptionPlan());
    }

    public function test_checkout_requires_both_midtrans_keys_before_accepting_payment(): void
    {
        config()->set('services.midtrans.server_key', null);
        config()->set('services.midtrans.client_key', null);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('paket.checkout'), [
                'plan' => 'premium',
                'billing_cycle' => 'monthly',
            ])
            ->assertOk()
            ->assertSee('MIDTRANS_SERVER_KEY')
            ->assertSee('MIDTRANS_CLIENT_KEY')
            ->assertSee('disabled', false);

        $this->actingAs($user)
            ->post(route('paket.payment'), [
                'plan' => 'premium',
                'billing_cycle' => 'monthly',
                'payment_method' => 'qris',
            ])
            ->assertRedirect(route('paket'));

        $this->assertDatabaseCount('subscriptions', 0);
    }

    private function pendingSubscription(User $user): Subscription
    {
        return $user->subscriptions()->create([
            'plan' => 'premium',
            'billing_cycle' => 'monthly',
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'qris',
            'payment_reference' => 'PQ-TEST-ORDER',
            'invoice_number' => 'PQ-TEST-ORDER',
            'snap_token' => 'test-snap-token',
            'amount' => 45000,
        ]);
    }
}
