<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    // payment_status, payment_proof, payment_note, paid_at sengaja TIDAK dimasukkan
    // agar tidak bisa diisi langsung dari form; diisi manual di controller.
    protected $fillable = [
        'order_code', 'customer_id', 'status', 'total', 'notes',
        'recipient_name', 'recipient_phone', 'shipping_address',
        'payment_method',
    ];

    protected $casts = [
        'total'   => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Order $order) {
            if (empty($order->order_code)) {
                $order->order_code = 'ORD-' . strtoupper(Str::random(8));
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Pesanan hanya bisa dibatalkan selagi berstatus 'pending'
    // dan pembayarannya belum diterima (lunas).
    public function canBeCancelled(): bool
    {
        return $this->status === 'pending' && $this->payment_status !== 'lunas';
    }

    /* ===== Pembayaran ===== */

    public function isTransfer(): bool
    {
        return $this->payment_method === 'transfer';
    }

    // Pelanggan boleh unggah bukti jika metode transfer, pesanan belum dibatalkan,
    // dan pembayaran belum dibayar atau sebelumnya ditolak.
    public function canUploadProof(): bool
    {
        return $this->isTransfer()
            && $this->status !== 'dibatalkan'
            && in_array($this->payment_status, ['belum_bayar', 'ditolak'], true);
    }

    public function paymentMethodLabel(): string
    {
        return $this->isTransfer() ? 'Transfer Bank' : 'Bayar di Tempat (COD)';
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'lunas'               => 'Lunas',
            'ditolak'             => 'Bukti Ditolak',
            default               => $this->isTransfer() ? 'Belum Dibayar' : 'Dibayar saat Barang Diterima',
        };
    }
}