<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan',
        'billing_cycle',
        'status',
        'payment_status',
        'payment_method',
        'payment_reference',
        'transaction_id',
        'payment_code',
        'invoice_number',
        'qr_payload',
        'qr_code_url',
        'payment_url',
        'snap_token',
        'payment_instructions',
        'amount',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
