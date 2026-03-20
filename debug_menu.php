<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$categories = App\Models\Category::active()->ordered()->with('activeProducts')->get();

echo "Categories count: " . $categories->count() . "\n";

foreach ($categories as $category) {
    echo "ID: {$category->id} Name: {$category->name} Products: {$category->activeProducts->count()}\n";
}

$html = view('customer.menu', [
    'categories' => $categories,
    'ref' => null,
    'cartCount' => 0
])->render();

echo "\nHTML analysis:\n";
echo "H2 tags found: " . substr_count($html, '<h2') . "\n";

$names = ['กาแฟร้อน', 'กาแฟเย็น', 'ปั่น', 'ชา', 'เบเกอรี่'];
foreach ($names as $name) {
    $found = strpos($html, $name) !== false ? 'YES' : 'NO';
    echo "{$name} found: {$found}\n";
}
