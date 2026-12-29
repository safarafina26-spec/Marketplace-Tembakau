<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_LABELS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'disetujui' => 'Disetujui',
        'diproses' => 'Diproses',
        'siap_dikirim' => 'Siap Dikirim / Diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = [
        'order_code',
        'offer_id',
        'product_id',
        'seller_id',
        'buyer_id',
        'agreed_price',
        'quantity',
        'total_amount',
        'status',
        'seller_confirmed_at',
        'buyer_confirmed_at',
        'shipping_notes',
        'cancelled_reason',
    ];

    protected function casts(): array
    {
        return [
            'agreed_price' => 'decimal:2',
            'quantity' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'seller_confirmed_at' => 'datetime',
            'buyer_confirmed_at' => 'datetime',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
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

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }
}
