<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'delivery_method', 'delivery_location_id',
        'delivery_fee', 'subtotal', 'total_amount', 'status',
        'expires_at', 'customer_name', 'customer_phone', 'note', 'ref',
    ];

    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryLocation()
    {
        return $this->belongsTo(DeliveryLocation::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class)->latest();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isExpired(): bool
    {
        return $this->status === 'pending_payment' && $this->expires_at && $this->expires_at->isPast();
    }

    public function getTotalCupsAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'รอชำระเงิน',
            'confirmed' => 'ชำระแล้ว',
            'preparing' => 'กำลังเตรียม',
            'ready' => 'พร้อมรับ',
            'completed' => 'เสร็จสิ้น',
            'expired' => 'หมดเวลา',
            'cancelled' => 'ยกเลิก',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'badge-pending',
            'confirmed' => 'badge-confirmed',
            'preparing' => 'badge-preparing',
            'ready' => 'badge-ready',
            'completed' => 'badge-completed',
            'expired' => 'badge-expired',
            'cancelled' => 'badge-cancelled',
            default => 'badge',
        };
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'CF' . date('ymd');
        $lastOrder = static::where('order_number', 'like', $prefix . '%')
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
