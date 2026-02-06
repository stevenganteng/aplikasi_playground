<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'playground_id',
        'booking_date',
        'start_time',
        'end_time',
        'status',
        'total_price',
        'payment_method',
        'payment_status',
        'payment_proof_path',
        'payment_rejected_reason',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELED = 'canceled';

    public const PAYMENT_METHOD_QRIS = 'qris';
    public const PAYMENT_METHOD_BANK = 'bank';
    public const PAYMENT_METHOD_EWALLET = 'ewallet';

    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_WAITING_CONFIRMATION = 'waiting_confirmation';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_REJECTED = 'rejected';
    public const PAYMENT_STATUS_CANCELED = 'canceled';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function playground()
    {
        return $this->belongsTo(Playground::class);
    }

    public function isPaymentPending(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PENDING
            || $this->payment_status === self::PAYMENT_STATUS_WAITING_CONFIRMATION;
    }

    public function isPaymentRejected(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_REJECTED;
    }
}

