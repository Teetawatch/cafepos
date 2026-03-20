<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function reserve(int $productId, int $quantity, ?int $orderId = null): bool
    {
        return DB::transaction(function () use ($productId, $quantity, $orderId) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            if ($product->stock_available < $quantity) {
                return false;
            }

            $product->increment('stock_reserved', $quantity);

            StockLog::create([
                'product_id' => $productId,
                'type' => 'reserve',
                'quantity' => $quantity,
                'order_id' => $orderId,
                'note' => 'จอง stock',
                'created_at' => now(),
            ]);

            return true;
        });
    }

    public function release(int $productId, int $quantity, ?int $orderId = null): void
    {
        DB::transaction(function () use ($productId, $quantity, $orderId) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            $product->decrement('stock_reserved', min($quantity, $product->stock_reserved));

            StockLog::create([
                'product_id' => $productId,
                'type' => 'release',
                'quantity' => $quantity,
                'order_id' => $orderId,
                'note' => 'คืน stock',
                'created_at' => now(),
            ]);
        });
    }

    public function deduct(int $productId, int $quantity, ?int $orderId = null): void
    {
        DB::transaction(function () use ($productId, $quantity, $orderId) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            $product->decrement('stock_total', $quantity);
            $product->decrement('stock_reserved', min($quantity, $product->stock_reserved));

            StockLog::create([
                'product_id' => $productId,
                'type' => 'deduct',
                'quantity' => $quantity,
                'order_id' => $orderId,
                'note' => 'ตัด stock (ชำระเงินสำเร็จ)',
                'created_at' => now(),
            ]);
        });
    }

    public function adjust(int $productId, int $newTotal, string $note = ''): void
    {
        DB::transaction(function () use ($productId, $newTotal, $note) {
            $product = Product::lockForUpdate()->findOrFail($productId);
            $diff = $newTotal - $product->stock_total;

            $product->update(['stock_total' => $newTotal]);

            StockLog::create([
                'product_id' => $productId,
                'type' => 'adjust',
                'quantity' => $diff,
                'note' => $note ?: "ปรับ stock เป็น {$newTotal}",
                'created_at' => now(),
            ]);
        });
    }
}
