<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Support\Facades\Log;

class SendOrderNotification
{
    public function handle(OrderPlaced $event): void
    {
        $user = $event->user;
        $orders = $event->orders;

        // For simplicity, just log it
        Log::info("Order placed by {$user->name}", [
            'order_ids' => $orders->pluck('id')->toArray()
        ]);
    }
}
