<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemOption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_item_id', 'product_option_id', 'option_name', 'additional_price',
    ];

    protected $casts = [
        'additional_price' => 'decimal:2',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function productOption()
    {
        return $this->belongsTo(ProductOption::class);
    }
}
