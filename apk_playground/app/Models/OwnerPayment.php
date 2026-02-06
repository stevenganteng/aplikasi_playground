<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OwnerPayment extends Model
{
    protected $fillable = [
        'user_id',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'ewallet_phone',
        'qris_image',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cek apakah data pembayaran lengkap untuk menerima booking (minimal satu metode).
     */
    public function isComplete(): bool
    {
        $hasBank = ! empty($this->bank_name) && ! empty($this->bank_account_number) && ! empty($this->bank_account_holder);
        $hasEwallet = ! empty($this->ewallet_phone);
        $hasQris = ! empty($this->qris_image);

        return $hasBank || $hasEwallet || $hasQris;
    }

    public function hasQris(): bool
    {
        return ! empty($this->qris_image);
    }

    public function hasBank(): bool
    {
        return ! empty($this->bank_name) && ! empty($this->bank_account_number) && ! empty($this->bank_account_holder);
    }

    public function hasEwallet(): bool
    {
        return ! empty($this->ewallet_phone);
    }
}
