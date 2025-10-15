<?php

namespace App\Services;

use App\Models\{Cart, CartItem, Order, OrderItem, Payment, Product};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\OrderPlaced;
use Exception;

class CheckoutService
{
    public function checkout()
    {
        return DB::transaction(function () {
            $user = Auth::user();
            $cart = Cart::with('items.product.vendor')
                ->where('user_id', $user->id)
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw new Exception("Cart is empty.");
            }

            // Group items by vendor
            $grouped = $cart->items->groupBy(fn($item) => $item->product->vendor_id);
            $orders = [];

            foreach ($grouped as $vendorId => $items) {
                $total = 0;

                // Create order per vendor
                $order = Order::create([
                    'user_id'   => $user->id,
                    'vendor_id' => $vendorId,
                    'total'     => 0,
                    'status'    => 'paid',
                ]);

                foreach ($items as $item) {
                    $product = $item->product;

                    if ($item->quantity > $product->stock) {
                        throw new Exception("Not enough stock for {$product->name}");
                    }

                    // Deduct stock
                    $product->decrement('stock', $item->quantity);

                    // Create order item
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $item->quantity,
                        'price'      => $product->price,
                    ]);

                    $total += $product->price * $item->quantity;
                }

                // Update total
                $order->update(['total' => $total]);

                // Create payment record
                Payment::create([
                    'order_id' => $order->id,
                    'status'   => 'paid',
                ]);

                $orders[] = $order;
            }

            // Clear cart
            $cart->items()->delete();
            $cart->delete();

            // Fire event
            event(new OrderPlaced($user, $orders));

            return $orders;
        });
    }
}
