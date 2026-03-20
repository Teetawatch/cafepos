<?php

namespace App\Http\Middleware;

use App\Models\ShopSetting;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckShopOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!ShopSetting::isOpen()) {
            return Inertia::render('Customer/ShopClosed')->toResponse($request)->setStatusCode(503);
        }

        return $next($request);
    }
}
