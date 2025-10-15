<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Exception;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(): JsonResponse
    {
        $cart = $this->cartService->getCart();
        return response()->json(['cart' => $cart]);
    }

    public function store(AddToCartRequest $request): JsonResponse
    {
        // dd($request->all());
        try {
            $item = $this->cartService->addToCart(
                $request->product_id,
                $request->quantity
            );
            return response()->json(['message' => 'Added to cart', 'item' => $item]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy($itemId): JsonResponse
    {
        $this->cartService->removeItem($itemId);
        return response()->json(['message' => 'Item removed']);
    }

    public function clear(): JsonResponse
    {
        $this->cartService->clearCart();
        return response()->json(['message' => 'Cart cleared']);
    }
}
