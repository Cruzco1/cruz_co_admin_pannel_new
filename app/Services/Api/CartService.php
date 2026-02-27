<?php

namespace App\Services\api;

use App\Models\Cart;
use App\Models\CartAddon;

class CartService
{
    /**
     * Create a new class instance.
     */


    public function addToCart(array $data): array
    {
        $addons = array_merge($data['optional'] ?? [], $data['required'] ?? []);
        sort($addons);

        // Check if user already has a cart from a different restaurant
        $existingCart = Cart::where('user_id', $data['user_id'])->first();
        if ($existingCart && $existingCart->restaurant_id != $data['restaurant_id']) {
            return [
                'status' => false,
                'message' => 'You can only add items from one restaurant at a time.'
            ];
        }

        $matchedCart = Cart::with('cart_addon')
            ->where('user_id', $data['user_id'])
            ->where('product_id', $data['product_id'])
            ->get()
            ->first(function ($cart) use ($addons) {
                $existingAddons = $cart->cart_addon->pluck('addon_id')->sort()->values()->all();
                return $existingAddons === $addons;
            });

        if ($matchedCart) {
            $matchedCart->qty += $data['qty'];
            $matchedCart->save();

            return ['status' => true, 'message' => 'Cart item updated successfully.'];
        }

        // Create new cart item
        $cart = Cart::create([
            'restaurant_id' => $data['restaurant_id'],
            'user_id' => $data['user_id'],
            'product_id' => $data['product_id'],
            'product_name' => $data['product_name'],
            'qty' => $data['qty'],
            'price' => $data['price'],
            'instructions' => $data['instructions'] ?? null,
            'latitude' => '',
            'longitude' => '',
        ]);

        // Save addons
        $addonData = array_map(fn($id) => [
            'cart_id' => $cart->id,
            'addon_id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ], $addons);

        CartAddon::insert($addonData);

        return ['status' => true, 'message' => 'Item added to cart successfully.'];
    }
}
