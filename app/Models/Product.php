<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'image',
        'stock_total', 'stock_reserved', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url', 'stock_available'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function options()
    {
        return $this->hasMany(ProductOption::class);
    }

    public function activeOptions()
    {
        return $this->hasMany(ProductOption::class)->where('is_active', true);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function getStockAvailableAttribute(): int
    {
        return $this->stock_total - $this->stock_reserved;
    }

    public function isInStock(): bool
    {
        return $this->stock_available > 0;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->whereRaw('stock_total - stock_reserved > 0');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return asset('storage/' . $this->image);
    }
}
