<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'shop_name' => ShopSetting::get('shop_name', 'Coffee Shop'),
            'is_open' => ShopSetting::get('is_open', '1'),
            'promptpay_number' => ShopSetting::get('promptpay_number', ''),
            'fee_per_cup' => ShopSetting::get('fee_per_cup', '5'),
            'free_delivery_cups' => ShopSetting::get('free_delivery_cups', '10'),
            'additional_shot_price' => ShopSetting::get('additional_shot_price', '10'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'promptpay_number' => 'nullable|string|max:20',
            'fee_per_cup' => 'required|numeric|min:0',
            'free_delivery_cups' => 'required|integer|min:1',
            'additional_shot_price' => 'required|numeric|min:0',
        ]);

        ShopSetting::set('shop_name', $request->shop_name);
        ShopSetting::set('promptpay_number', $request->promptpay_number);
        ShopSetting::set('fee_per_cup', $request->fee_per_cup);
        ShopSetting::set('free_delivery_cups', $request->free_delivery_cups);
        ShopSetting::set('additional_shot_price', $request->additional_shot_price);

        return back()->with('success', 'บันทึกการตั้งค่าสำเร็จ');
    }

    public function toggleShop()
    {
        $current = ShopSetting::get('is_open', '1');
        ShopSetting::set('is_open', $current === '1' ? '0' : '1');

        $status = $current === '1' ? 'ปิด' : 'เปิด';

        return back()->with('success', "{$status}ร้านแล้ว");
    }
}
