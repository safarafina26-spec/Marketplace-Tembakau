<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'offer_code',
        'product_id',
        'seller_id',
        'buyer_id',
        'initial_price',
        'offered_price',
        'quantity',
        'notes',
        'status',
        'last_offered_by',
        'offered_at',
        'expires_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'initial_price' => 'decimal:2',
            'offered_price' => 'decimal:2',
            'quantity' => 'decimal:2',
            'offered_at' => 'datetime',
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function lastOfferer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_offered_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OfferHistory::class)->latest();
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
