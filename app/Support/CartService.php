<?php

namespace App\Support;

use App\Models\GownDetail;

class CartService
{
    public static function get(): array
    {
        return session('cart', []);
    }

    public static function add(GownDetail $gown, int $quantity = 1): void
    {
        $cart = self::get();
        $key = (string) $gown->gown_id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'gown_id' => $gown->gown_id,
                'name' => $gown->name,
                'size' => $gown->size,
                'color' => $gown->color,
                'price_per_day' => (float) $gown->rental_price,
                'quantity' => $quantity,
                'image_url' => $gown->image_url,
            ];
        }

        session(['cart' => $cart]);
    }

    public static function updateQuantity(int $gownId, int $quantity): void
    {
        $cart = self::get();
        $key = (string) $gownId;

        if (!isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }

        session(['cart' => $cart]);
    }

    public static function remove(int $gownId): void
    {
        $cart = self::get();
        unset($cart[(string) $gownId]);
        session(['cart' => $cart]);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::get(), 'quantity'));
    }

    public static function subtotalPerDay(): float
    {
        return array_reduce(self::get(), function (float $sum, array $item): float {
            return $sum + ($item['price_per_day'] * $item['quantity']);
        }, 0.0);
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }
}
