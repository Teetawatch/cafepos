<?php

namespace App\Services;

use App\Models\ShopSetting;
use Illuminate\Support\Str;

class CartService
{
    protected string $sessionKey = 'cart';

    public function getItems(): array
    {
        return session($this->sessionKey, []);
    }

    public function add(array $item): string
    {
        $items = $this->getItems();
        $cartId = Str::uuid()->toString();

        $items[$cartId] = [
            'product_id' => $item['product_id'],
            'product_name' => $item['product_name'],
            'product_price' => $item['product_price'],
            'product_image' => $item['product_image'] ?? null,
            'quantity' => $item['quantity'] ?? 1,
            'sweetness_level' => $item['sweetness_level'] ?? '100%',
            'additional_shot' => $item['additional_shot'] ?? false,
            'additional_shot_price' => $item['additional_shot'] ? (float) ShopSetting::get('additional_shot_price', 10) : 0,
            'options' => $item['options'] ?? [],
            'note' => $item['note'] ?? '',
        ];

        session([$this->sessionKey => $items]);

        return $cartId;
    }

    public function remove(string $cartId): void
    {
        $items = $this->getItems();
        unset($items[$cartId]);
        session([$this->sessionKey => $items]);
    }

    public function updateQuantity(string $cartId, int $quantity): void
    {
        $items = $this->getItems();
        if (isset($items[$cartId])) {
            $items[$cartId]['quantity'] = max(1, $quantity);
            session([$this->sessionKey => $items]);
        }
    }

    public function clear(): void
    {
        session()->forget($this->sessionKey);
    }

    public function getItemTotal(array $item): float
    {
        $basePrice = (float) $item['product_price'];
        $shotPrice = $item['additional_shot'] ? (float) $item['additional_shot_price'] : 0;
        $optionsPrice = collect($item['options'] ?? [])->sum('additional_price');

        return ($basePrice + $shotPrice + $optionsPrice) * $item['quantity'];
    }

    public function getSubtotal(): float
    {
        $items = $this->getItems();
        $total = 0;

        foreach ($items as $item) {
            $total += $this->getItemTotal($item);
        }

        return $total;
    }

    public function getTotalCups(): int
    {
        return collect($this->getItems())->sum('quantity');
    }

    public function count(): int
    {
        return count($this->getItems());
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }
}
