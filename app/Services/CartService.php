<?php

namespace App\Services;

use App\Models\{Cart, CartItem, Product};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class CartService
{
    public function addToCart($productId, $quantity)
    {
        return DB::transaction(function () use ($productId, $quantity) {
            $user = Auth::user();
            $product = Product::findOrFail($productId);

            if ($quantity > $product->stock) {
                throw new Exception("Not enough stock for product: {$product->name}");
            }

            // Get or create user cart
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            // Add or update item
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                $newQty = $cartItem->quantity + $quantity;
                if ($newQty > $product->stock) {
                    throw new Exception("Quantity exceeds stock for {$product->name}");
                }
                $cartItem->update(['quantity' => $newQty]);
            } else {
                $cartItem = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }

            return $cartItem->load('product');
        });
    }

    public function getCart()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product.vendor')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return [];
        }

        // Group items by vendor
        return $cart->items->groupBy(fn($item) => $item->product->vendor->name);
    }

    public function removeItem($itemId)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) return;

        CartItem::where('id', $itemId)
            ->where('cart_id', $cart->id)
            ->delete();
    }

    public function clearCart()
    {
        $user = Auth::user();
        Cart::where('user_id', $user->id)->delete();
    }
}
