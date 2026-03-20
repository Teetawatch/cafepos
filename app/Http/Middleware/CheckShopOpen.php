<?php

namespace App\Http\Middleware;

use App\Models\ShopSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckShopOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!ShopSetting::isOpen()) {
            return response()->view('customer.shop-closed', [], 503);
        }

        return $next($request);
    }
}
