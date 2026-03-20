<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PromptPayService;
use Illuminate\Http\Request;
use Inertia\Inertia;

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

        $order->load('items.options', 'deliveryLocation', 'payment');
        $qrUrl = $promptPayService->generateQrBase64((float) $order->total_amount);

        return Inertia::render('Customer/Payment', [
            'order' => $order,
            'qrUrl' => $qrUrl,
        ]);
    }

    public function uploadSlip(Request $request, Order $order)
    {
        if ($order->status !== 'pending_payment') {
            return redirect()->route('payment.show', $order)->with('error', 'ไม่สามารถอัปโหลดสลิปได้');
        }

        if ($order->isExpired()) {
            return redirect()->route('menu.index')->with('error', 'ออเดอร์หมดเวลาแล้ว');
        }

        $request->validate([
            'slip' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'slip.required' => 'กรุณาเลือกไฟล์สลิป',
            'slip.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'slip.mimes' => 'รองรับไฟล์ jpg, jpeg, png, webp เท่านั้น',
            'slip.max' => 'ขนาดไฟล์ต้องไม่เกิน 5MB',
        ]);

        $path = $request->file('slip')->store('slips', 'public');

        $payment = $order->payment;
        if ($payment) {
            $payment->update(['slip_image' => $path]);
        }

        return redirect()->route('payment.show', $order)->with('success', 'อัปโหลดสลิปสำเร็จ กรุณารอการยืนยันจากร้านค้า');
    }
}
