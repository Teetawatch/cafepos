<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryLocation;
use Illuminate\Http\Request;

class DeliveryLocationController extends Controller
{
    public function index()
    {
        $locations = DeliveryLocation::latest()->get();
        return view('admin.delivery-locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.delivery-locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'fee_per_cup' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        DeliveryLocation::create($validated);

        return redirect()->route('admin.delivery-locations.index')->with('success', 'เพิ่มสถานที่จัดส่งสำเร็จ');
    }

    public function show(DeliveryLocation $deliveryLocation)
    {
        return redirect()->route('admin.delivery-locations.edit', $deliveryLocation);
    }

    public function edit(DeliveryLocation $deliveryLocation)
    {
        return view('admin.delivery-locations.edit', compact('deliveryLocation'));
    }

    public function update(Request $request, DeliveryLocation $deliveryLocation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'fee_per_cup' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $deliveryLocation->update($validated);

        return redirect()->route('admin.delivery-locations.index')->with('success', 'อัปเดตสถานที่จัดส่งสำเร็จ');
    }

    public function destroy(DeliveryLocation $deliveryLocation)
    {
        $deliveryLocation->delete();

        return redirect()->route('admin.delivery-locations.index')->with('success', 'ลบสถานที่จัดส่งสำเร็จ');
    }
}
