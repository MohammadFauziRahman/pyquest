<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('payment_reference');
            $table->string('payment_code')->nullable()->after('invoice_number');
            $table->text('qr_payload')->nullable()->after('payment_code');
            $table->text('payment_instructions')->nullable()->after('qr_payload');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['invoice_number', 'payment_code', 'qr_payload', 'payment_instructions']);
        });
    }
};
