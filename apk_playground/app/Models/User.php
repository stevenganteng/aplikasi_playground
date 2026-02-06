<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /** Role yang boleh dipilih di form manajemen user (dropdown). */
    public const ROLE_OPTIONS = ['customer', 'owner', 'superadmin'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Bookings made by the user (as customer).
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Playgrounds owned by the user (as owner).
     */
    public function playgrounds()
    {
        return $this->hasMany(Playground::class, 'owner_id');
    }

    /**
     * Data pembayaran owner (untuk QRIS, Transfer Bank, E-Wallet).
     */
    public function ownerPayment()
    {
        return $this->hasOne(OwnerPayment::class);
    }

    /**
     * Reviews written by the user.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /** Cek apakah user boleh mengelola playground (owner atau superadmin). */
    public function canManagePlayground(): bool
    {
        return $this->isOwner() || $this->isSuperadmin();
    }

    /** Hanya owner yang boleh akses Pengaturan Pembayaran (termasuk superadmin). */
    public function canAccessPaymentSettings(): bool
    {
        return $this->isOwner() || $this->isSuperadmin();
    }
}
