<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced
{
    use Dispatchable, SerializesModels;

    public $user;
    public $orders;

    public function __construct(User $user, $orders)
    {
        $this->user = $user;
        $this->orders = $orders;
    }
}
