<?php

namespace App\Http\Middleware;

use App\Models\Order;
use App\Services\OrderService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExpireOrders
{
    public function handle(Request $request, Closure $next): Response
    {
        Order::where('status', 'pending_payment')
            ->where('expires_at', '<', now())
            ->each(function ($order) {
                app(OrderService::class)->expireOrder($order);
            });

        return $next($request);
    }
}
