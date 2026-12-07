<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->unique('invoice_number');
            $table->string('transaction_id')->nullable()->after('payment_reference');
            $table->text('qr_code_url')->nullable()->after('qr_payload');
            $table->text('payment_url')->nullable()->after('qr_code_url');
        });

        DB::table('subscriptions')
            ->whereNotNull('qr_payload')
            ->whereNull('qr_code_url')
            ->where('payment_status', 'pending')
            ->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn(['transaction_id', 'qr_code_url', 'payment_url']);
        });
    }
};
