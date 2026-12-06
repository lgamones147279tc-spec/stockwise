<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StockWiseDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staff@stockwise.com'],
            ['name' => 'StockWise Staff', 'password' => Hash::make('Staff12345'), 'role' => 'staff']
        );

        $suppliers = [];
        foreach (['Motoparts Davao Supply', 'Tagum Lube Traders', 'Mindanao Moto Wholesale', 'Davao Tire Center'] as $name) {
            $suppliers[$name] = Supplier::firstOrCreate(['supplier_name' => $name]);
        }

        $categories = [];
        foreach (['Brakes', 'Lubricants', 'Drive Parts', 'Electrical', 'Filters', 'Tires', 'Lighting', 'Cables'] as $name) {
            $categories[$name] = Category::firstOrCreate(['category_name' => $name]);
        }

        // code, name, category, supplier, purchase, selling, stock, minimum
        $products = [
            ['BRK-001', 'Brake Pad Set (Front)', 'Brakes', 'Motoparts Davao Supply', 180, 260, 40, 10],
            ['BRK-002', 'Brake Shoe (Rear)', 'Brakes', 'Motoparts Davao Supply', 150, 220, 35, 10],
            ['OIL-001', 'Engine Oil 1L 10W-40', 'Lubricants', 'Tagum Lube Traders', 210, 290, 60, 15],
            ['OIL-002', 'Gear Oil 120ml', 'Lubricants', 'Tagum Lube Traders', 35, 55, 80, 20],
            ['CHN-001', 'Drive Chain 428H-120L', 'Drive Parts', 'Motoparts Davao Supply', 320, 450, 18, 5],
            ['SPK-001', 'Spark Plug CR7HSA', 'Electrical', 'Mindanao Moto Wholesale', 55, 85, 100, 25],
            ['BAT-001', 'Motorcycle Battery 12V 5Ah', 'Electrical', 'Mindanao Moto Wholesale', 650, 850, 10, 3],
            ['FLT-001', 'Air Filter (Mio)', 'Filters', 'Mindanao Moto Wholesale', 90, 140, 30, 8],
            ['TIR-001', 'Tire 80/90-14 Tubeless', 'Tires', 'Davao Tire Center', 780, 980, 14, 4],
            ['LGT-001', 'Headlight Bulb 35W', 'Lighting', 'Mindanao Moto Wholesale', 40, 70, 12, 12],
            ['CBL-001', 'Clutch Cable', 'Cables', 'Motoparts Davao Supply', 70, 110, 6, 8],
        ];

        foreach ($products as [$code, $name, $cat, $sup, $buy, $sell, $stock, $min]) {
            Product::updateOrCreate(
                ['product_code' => $code],
                [
                    'product_name' => $name,
                    'category_id' => $categories[$cat]->id,
                    'supplier_id' => $suppliers[$sup]->id,
                    'purchase_price' => $buy,
                    'selling_price' => $sell,
                    'stock_quantity' => $stock,
                    'minimum_stock' => $min,
                ]
            );
        }
    }
}