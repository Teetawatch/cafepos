<?php

namespace App\Services;

use App\Models\DeliveryLocation;
use App\Models\ShopSetting;

class DeliveryFeeService
{
    public function calculate(int $totalCups, ?int $deliveryLocationId): float
    {
        if (!$deliveryLocationId) {
            return 0;
        }

        $freeDeliveryCups = (int) ShopSetting::get('free_delivery_cups', 10);

        if ($totalCups >= $freeDeliveryCups) {
            return 0;
        }

        $location = DeliveryLocation::find($deliveryLocationId);

        if (!$location) {
            return 0;
        }

        return (float) $location->fee_per_cup * $totalCups;
    }
}
