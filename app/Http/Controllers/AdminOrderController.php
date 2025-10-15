<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AdminOrderController extends Controller
{
    public function __construct()
    {
        // Only admin can access
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'admin') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            return $next($request);
        });
    }

    //  View all orders + filter
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'vendor', 'items.product', 'payment']);

        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->has('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);

        return response()->json($orders);
    }

    public function show($id): JsonResponse
    {
        $order = Order::with(['user', 'vendor', 'items.product', 'payment'])
            ->findOrFail($id);

        return response()->json($order);
    }
}
