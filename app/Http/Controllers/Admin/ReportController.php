<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $orders = Order::whereIn('status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->whereDate('created_at', $date)
            ->with('items')
            ->get();

        $totalSales = $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $pickupOrders = $orders->where('delivery_method', 'pickup')->count();
        $deliveryOrders = $orders->where('delivery_method', 'delivery')->count();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->whereDate('orders.created_at', $date)
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.item_total) as total_sales'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->get();

        return view('admin.reports.daily', compact(
            'date', 'totalSales', 'totalOrders',
            'pickupOrders', 'deliveryOrders', 'topProducts', 'orders'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $year = (int) substr($month, 0, 4);
        $mon = (int) substr($month, 5, 2);

        $dailySales = DB::table('orders')
            ->whereIn('status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalSales = $dailySales->sum('total');
        $totalOrders = $dailySales->sum('count');

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['confirmed', 'preparing', 'ready', 'completed'])
            ->whereYear('orders.created_at', $year)
            ->whereMonth('orders.created_at', $mon)
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.item_total) as total_sales'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->get();

        return view('admin.reports.monthly', compact(
            'month', 'dailySales', 'totalSales', 'totalOrders', 'topProducts'
        ));
    }
}
