<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_PETANI = 'petani';
    public const ROLE_PENGEPUL = 'pengepul';
    public const ROLE_PEDAGANG = 'pedagang';
    public const ROLE_GUDANG = 'gudang';
    public const ROLE_ADMIN = 'admin';

    public const PUBLIC_ROLES = [
        self::ROLE_PETANI => 'Petani',
        self::ROLE_PENGEPUL => 'Pengepul',
        self::ROLE_PEDAGANG => 'Pedagang',
        self::ROLE_GUDANG => 'Gudang Tembakau',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'can_sell',
        'verification_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'can_sell' => 'boolean',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function canSellProducts(): bool
    {
        return $this->role === self::ROLE_PETANI
            || ($this->can_sell && in_array($this->role, [self::ROLE_PENGEPUL, self::ROLE_PEDAGANG], true))
            || $this->isAdmin();
    }

    public function canMakeOffers(): bool
    {
        return in_array($this->role, [self::ROLE_PENGEPUL, self::ROLE_PEDAGANG, self::ROLE_GUDANG], true);
    }

    public function roleLabel(): string
    {
        return self::PUBLIC_ROLES[$this->role] ?? ($this->role === self::ROLE_ADMIN ? 'Admin' : ucfirst($this->role));
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function sentOffers(): HasMany
    {
        return $this->hasMany(Offer::class, 'buyer_id');
    }

    public function receivedOffers(): HasMany
    {
        return $this->hasMany(Offer::class, 'seller_id');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id');
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }
}
