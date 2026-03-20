<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PromptPayService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Order $order, PromptPayService $promptPayService)
    {
        if ($order->status !== 'pending_payment') {
            if (in_array($order->status, ['confirmed', 'preparing', 'ready', 'completed'])) {
                return redirect()->route('order.success', $order);
            }
            return redirect()->route('menu.index')->with('error', 'ออเดอร์นี้ไม่สามารถชำระเงินได้');
        }

        if ($order->isExpired()) {
            return redirect()->route('menu.index')->with('error', 'ออเดอร์หมดเวลาแล้ว');
        }

        $order->load('items.options', 'deliveryLocation');
        $qrUrl = $promptPayService->generateQrBase64((float) $order->total_amount);

        return view('customer.payment', [
            'order' => $order,
            'qrUrl' => $qrUrl,
            'cartCount' => 0,
        ]);
    }
}
