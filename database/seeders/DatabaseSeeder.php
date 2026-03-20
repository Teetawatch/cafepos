<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DeliveryLocation;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\ShopSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@coffee.com',
            'password' => Hash::make('password'),
        ]);

        // Shop Settings
        $settings = [
            'shop_name' => 'Coffee Shop',
            'is_open' => '1',
            'promptpay_number' => '0812345678',
            'fee_per_cup' => '5',
            'free_delivery_cups' => '10',
            'additional_shot_price' => '10',
        ];
        foreach ($settings as $key => $value) {
            ShopSetting::create(['key' => $key, 'value' => $value]);
        }

        // Categories
        $hotCoffee = Category::create(['name' => 'กาแฟร้อน', 'sort_order' => 1, 'is_active' => true]);
        $icedCoffee = Category::create(['name' => 'กาแฟเย็น', 'sort_order' => 2, 'is_active' => true]);
        $blended = Category::create(['name' => 'ปั่น', 'sort_order' => 3, 'is_active' => true]);
        $tea = Category::create(['name' => 'ชา', 'sort_order' => 4, 'is_active' => true]);
        $bakery = Category::create(['name' => 'เบเกอรี่', 'sort_order' => 5, 'is_active' => true]);

        // Hot Coffee Products
        $products = [
            [$hotCoffee->id, 'เอสเปรสโซ', 'กาแฟเอสเปรสโซเข้มข้น', 50, 100],
            [$hotCoffee->id, 'อเมริกาโน่ร้อน', 'เอสเปรสโซเติมน้ำร้อน', 55, 100],
            [$hotCoffee->id, 'คาปูชิโน่', 'เอสเปรสโซ นม ฟองนมนุ่ม', 65, 80],
            [$hotCoffee->id, 'ลาเต้ร้อน', 'เอสเปรสโซเติมนมร้อน', 65, 80],
            [$hotCoffee->id, 'มอคค่าร้อน', 'เอสเปรสโซ ช็อกโกแลต นม', 70, 70],
            // Iced Coffee
            [$icedCoffee->id, 'อเมริกาโน่เย็น', 'เอสเปรสโซเติมน้ำเย็น', 60, 100],
            [$icedCoffee->id, 'ลาเต้เย็น', 'เอสเปรสโซเติมนมเย็น', 70, 90],
            [$icedCoffee->id, 'มอคค่าเย็น', 'เอสเปรสโซ ช็อกโกแลต นมเย็น', 75, 80],
            [$icedCoffee->id, 'คาราเมลมัคคิอาโต้', 'เอสเปรสโซ คาราเมล นม', 80, 70],
            [$icedCoffee->id, 'ดัตช์คอฟฟี่', 'กาแฟสกัดเย็นพรีเมียม', 90, 50],
            // Blended
            [$blended->id, 'ฟราปปูชิโน่', 'กาแฟปั่นเนื้อละเอียด', 85, 60],
            [$blended->id, 'ช็อกโกแลตปั่น', 'ช็อกโกแลตปั่นหอมเข้มข้น', 80, 60],
            [$blended->id, 'ชาเขียวปั่น', 'ชาเขียวมัทฉะปั่น', 80, 60],
            // Tea
            [$tea->id, 'ชาเขียวร้อน', 'ชาเขียวมัทฉะร้อน', 55, 80],
            [$tea->id, 'ชาไทยเย็น', 'ชาไทยใส่นมเย็น', 55, 80],
            [$tea->id, 'ชามะนาว', 'ชาเลมอนสดชื่น', 50, 80],
            // Bakery
            [$bakery->id, 'ครัวซองต์', 'ครัวซองต์เนยฝรั่งเศส', 65, 30],
            [$bakery->id, 'บราวนี่', 'บราวนี่ช็อกโกแลตเข้มข้น', 55, 30],
            [$bakery->id, 'คุกกี้', 'คุกกี้ช็อกชิพโฮมเมด', 40, 40],
        ];

        foreach ($products as [$catId, $name, $desc, $price, $stock]) {
            $product = Product::create([
                'category_id' => $catId,
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'stock_total' => $stock,
                'stock_reserved' => 0,
                'is_active' => true,
            ]);

            // Add options to some coffee products
            if (in_array($catId, [$hotCoffee->id, $icedCoffee->id, $blended->id])) {
                ProductOption::create(['product_id' => $product->id, 'name' => 'วิปครีม', 'additional_price' => 15, 'is_active' => true]);
                ProductOption::create(['product_id' => $product->id, 'name' => 'นมโอ๊ต', 'additional_price' => 20, 'is_active' => true]);
            }
        }

        // Delivery Locations
        DeliveryLocation::create(['name' => 'อาคาร A', 'address' => 'อาคาร A ชั้น 1', 'fee_per_cup' => 5, 'is_active' => true]);
        DeliveryLocation::create(['name' => 'อาคาร B', 'address' => 'อาคาร B ชั้น 2', 'fee_per_cup' => 8, 'is_active' => true]);
        DeliveryLocation::create(['name' => 'หอพัก C', 'address' => 'หอพัก C ล็อบบี้', 'fee_per_cup' => 10, 'is_active' => true]);
    }
}
