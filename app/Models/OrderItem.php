<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'product_price',
        'quantity', 'sweetness_level', 'additional_shot',
        'additional_shot_price', 'item_total', 'note',
    ];

    protected $casts = [
        'product_price' => 'decimal:2',
        'additional_shot' => 'boolean',
        'additional_shot_price' => 'decimal:2',
        'item_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function options()
    {
        return $this->hasMany(OrderItemOption::class);
    }
}
