<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    public const PAYMENT_METHODS = [
        'tunai' => 'Tunai (Kesepakatan Langsung)',
        'transfer_langsung' => 'Transfer Langsung Penjual & Pembeli',
        'tempo_kesepakatan' => 'Tempo Sesuai Kesepakatan',
    ];

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = [
        'transaction_code',
        'order_id',
        'seller_id',
        'buyer_id',
        'agreed_price',
        'quantity',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_proof_path',
        'completion_proof_path',
        'notes',
        'paid_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'agreed_price' => 'decimal:2',
            'quantity' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
