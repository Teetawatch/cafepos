<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $query = Order::with('items', 'deliveryLocation', 'payment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.options', 'deliveryLocation', 'payments');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,completed,cancelled',
        ]);

        $newStatus = $request->status;

        try {
            if ($newStatus === 'confirmed' && $order->status === 'pending_payment') {
                $this->orderService->confirmPayment($order, $request->note ?? '');
            } elseif ($newStatus === 'cancelled') {
                $this->orderService->cancelOrder($order);
            } else {
                $this->orderService->updateStatus($order, $newStatus);
            }

            return back()->with('success', 'อัปเดตสถานะสำเร็จ');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
