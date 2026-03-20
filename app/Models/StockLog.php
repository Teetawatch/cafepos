<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id', 'type', 'quantity', 'order_id', 'note', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'reserve' => 'จอง',
            'release' => 'คืน',
            'deduct' => 'ตัด',
            'adjust' => 'ปรับ',
            default => $this->type,
        };
    }
}
