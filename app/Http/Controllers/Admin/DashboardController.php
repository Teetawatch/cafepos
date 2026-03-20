<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();

        $todaySales = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->where('created_at', '>=', $today)
            ->sum('total_amount');

        $todayOrders = Order::where('created_at', '>=', $today)->count();

        $pendingOrders = Order::where('status', 'pending_payment')->count();

        $lowStockProducts = Product::active()
            ->whereRaw('stock_total - stock_reserved <= 5')
            ->get();

        $recentOrders = Order::with('items')
            ->latest()
            ->take(10)
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->where('orders.created_at', '>=', $today)
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales', 'todayOrders', 'pendingOrders',
            'lowStockProducts', 'recentOrders', 'topProducts'
        ));
    }
}
