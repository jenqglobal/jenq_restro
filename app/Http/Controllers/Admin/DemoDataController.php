<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DemoDataController extends Controller
{
    public function seed()
    {
        $tenantId = 1;
        $outletId = 1;
        
        // Create outlet if not exists
        $outletExists = DB::table('outlets')->where('id', 1)->first();
        if (!$outletExists) {
            DB::table('outlets')->insert([
                'id' => 1,
                'tenant_id' => 1,
                'name' => 'JenQ Restro Main',
                'slug' => 'jenq-restro-main',
                'address' => '123 Food Street, Mumbai',
                'city' => 'Mumbai',
                'phone' => '+91 9876543210',
                'email' => 'info@jenq.com',
                'gstin' => '27AAABC1234A1Z5',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Create 10 Tables
        for ($i = 1; $i <= 10; $i++) {
            DB::table('tables')->updateOrInsert(
                ['table_number' => 'T' . $i],
                ['outlet_id' => $outletId, 'table_number' => 'T' . $i, 'capacity' => ($i <= 4 ? 2 : ($i <= 8 ? 4 : 6)), 'status' => $i <= 3 ? 'occupied' : 'available', 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Create Menu Categories
        $categories = [
            ['Main Course', 1],
            ['Starters', 2],
            ['Beverages', 3],
            ['Desserts', 4],
            ['Breads', 5]
        ];
        $categoryIds = [];
        foreach ($categories as $cat) {
            $id = DB::table('menu_categories')->updateOrInsert(
                ['name' => $cat[0]],
                ['outlet_id' => $outletId, 'name' => $cat[0], 'slug' => strtolower(str_replace(' ', '-', $cat[0])), 'sort_order' => $cat[1], 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
            $categoryIds[$cat[0]] = DB::table('menu_categories')->where('name', $cat[0])->first()->id ?? $id;
        }

        // Create Menu Items
        $menuItems = [
            // Main Course
            ['Butter Chicken', 350, $categoryIds['Main Course']],
            ['Paneer Masala', 280, $categoryIds['Main Course']],
            ['Dal Makhani', 220, $categoryIds['Main Course']],
            ['Chicken Biryani', 320, $categoryIds['Main Course']],
            ['Veg Biryani', 250, $categoryIds['Main Course']],
            ['Fish Curry', 380, $categoryIds['Main Course']],
            ['Mutton Rogan Josh', 420, $categoryIds['Main Course']],
            ['Palak Paneer', 260, $categoryIds['Main Course']],
            // Starters
            ['Garlic Bread', 120, $categoryIds['Starters']],
            ['Cheese Nachos', 180, $categoryIds['Starters']],
            ['Masala Papad', 80, $categoryIds['Starters']],
            ['Chicken Tikka', 220, $categoryIds['Starters']],
            ['Paneer Pakora', 150, $categoryIds['Starters']],
            ['Spring Roll', 100, $categoryIds['Starters']],
            // Beverages
            ['Cola', 60, $categoryIds['Beverages']],
            ['Lemon Soda', 80, $categoryIds['Beverages']],
            ['Mango Lassi', 100, $categoryIds['Beverages']],
            ['Masala Chai', 50, $categoryIds['Beverages']],
            ['Coffee', 80, $categoryIds['Beverages']],
            ['Fresh Lime', 70, $categoryIds['Beverages']],
            // Desserts
            ['Gulab Jamun', 80, $categoryIds['Desserts']],
            ['Ice Cream', 120, $categoryIds['Desserts']],
            ['Brownie', 150, $categoryIds['Desserts']],
            ['Kulfi', 100, $categoryIds['Desserts']],
            // Breads
            ['Butter Naan', 40, $categoryIds['Breads']],
            ['Garlic Naan', 60, $categoryIds['Breads']],
            ['Tandoori Roti', 30, $categoryIds['Breads']],
            ['Kulcha', 50, $categoryIds['Breads']]
        ];
        
        foreach ($menuItems as $item) {
            DB::table('menu_items')->updateOrInsert(
                ['name' => $item[0]],
                ['outlet_id' => $outletId, 'category_id' => $item[2], 'name' => $item[0], 'slug' => strtolower(str_replace(' ', '-', $item[0])), 'price' => $item[1], 'is_available' => 1, 'preparation_time' => 15, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Create Customers
        $customers = [
            ['Rahul Sharma', '+919876543210', 'rahul@example.com', 'Mumbai'],
            ['Priya Patel', '+919876543211', 'priya@example.com', 'Mumbai'],
            ['Amit Singh', '+919876543212', 'amit@example.com', 'Thane'],
            ['Neha Gupta', '+919876543213', 'neha@example.com', 'Andheri'],
            ['Vikram Joshi', '+919876543214', 'vikram@example.com', 'Powai'],
            ['Anjali Reddy', '+919876543215', 'anjali@example.com', 'Bandra'],
            ['Sanjay Kumar', '+919876543216', 'sanjay@example.com', 'Dadar'],
            ['Meera Shah', '+919876543217', 'meera@example.com', 'Kurla'],
            ['Raj Malhotra', '+919876543218', 'raj@example.com', 'Ghatkopar'],
            ['Sofia Khan', '+919876543219', 'sofia@example.com', 'Juhu']
        ];
        
        foreach ($customers as $cust) {
            DB::table('customers')->updateOrInsert(
                ['phone' => $cust[1]],
                ['outlet_id' => $outletId, 'tenant_id' => $tenantId, 'name' => $cust[0], 'phone' => $cust[1], 'email' => $cust[2], 'city' => $cust[3], 'loyalty_points' => rand(100, 1000), 'loyalty_level' => 'Bronze', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Create Inventory Items
        $inventoryItems = [
            ['Chicken', 'kg', 50, 10, 150],
            ['Paneer', 'kg', 30, 5, 200],
            ['Rice', 'kg', 100, 20, 50],
            ['Wheat Flour', 'kg', 80, 15, 30],
            ['Oil', 'l', 40, 10, 80],
            ['Ghee', 'kg', 15, 5, 400],
            ['Spices Mix', 'pack', 25, 8, 120],
            ['Tomatoes', 'kg', 40, 10, 40],
            ['Onions', 'kg', 50, 12, 30],
            ['Milk', 'l', 60, 15, 25]
        ];
        
        foreach ($inventoryItems as $inv) {
            DB::table('inventory_items')->updateOrInsert(
                ['name' => $inv[0]],
                ['outlet_id' => $outletId, 'name' => $inv[0], 'slug' => strtolower(str_replace(' ', '-', $inv[0])), 'unit' => $inv[1], 'current_stock' => $inv[2], 'min_stock_level' => $inv[3], 'cost_price' => $inv[4], 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Create some orders
        for ($i = 1; $i <= 5; $i++) {
            $orderId = DB::table('orders')->insertGetId([
                'outlet_id' => $outletId,
                'table_id' => $i <= 3 ? $i : null,
                'user_id' => 1,
                'order_number' => 'ORD-' . date('Ym') . '-' . str_pad($i, 4, '0', 'STR_PAD_LEFT'),
                'order_type' => $i <= 3 ? 'dine-in' : ($i == 4 ? 'takeaway' : 'delivery'),
                'status' => 'completed',
                'subtotal' => rand(500, 1500),
                'tax_amount' => rand(90, 270),
                'discount_amount' => 0,
                'total' => rand(590, 1770),
                'paid_amount' => rand(590, 1770),
                'change_amount' => 0,
                'order_date' => now(),
                'created_at' => now()->subHours(rand(1, 48)),
                'updated_at' => now()
            ]);
            
            // Add order items
            $itemCount = rand(2, 5);
            $items = DB::table('menu_items')->inRandomOrder()->limit($itemCount)->get();
            foreach ($items as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'menu_item_id' => $item->id,
                    'item_name' => $item->name,
                    'quantity' => rand(1, 3),
                    'unit_price' => $item->price,
                    'total_price' => $item->price * rand(1, 3),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Create coupons
        DB::table('coupons')->updateOrInsert(
            ['code' => 'WELCOME10'],
            ['tenant_id' => $tenantId, 'code' => 'WELCOME10', 'name' => 'Welcome Offer', 'type' => 'percentage', 'value' => 10, 'min_order_amount' => 500, 'max_discount_amount' => 100, 'valid_from' => now(), 'valid_until' => now()->addDays(30), 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
        );
        
        DB::table('coupons')->updateOrInsert(
            ['code' => 'FLAT200'],
            ['tenant_id' => $tenantId, 'code' => 'FLAT200', 'name' => 'Flat Discount', 'type' => 'fixed', 'value' => 200, 'min_order_amount' => 1000, 'valid_from' => now(), 'valid_until' => now()->addDays(30), 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
        );

        // Create taxes
        DB::table('taxes')->updateOrInsert(
            ['name' => 'GST'],
            ['tenant_id' => $tenantId, 'name' => 'GST', 'slug' => 'gst', 'type' => 'percentage', 'rate' => 18, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
        );

        return response()->json([
            'success' => true, 
            'message' => 'Demo data created successfully!',
            'data' => [
                'tables' => DB::table('tables')->count(),
                'categories' => DB::table('menu_categories')->count(),
                'menu_items' => DB::table('menu_items')->count(),
                'customers' => DB::table('customers')->count(),
                'inventory' => DB::table('inventory_items')->count(),
                'orders' => DB::table('orders')->count()
            ]
        ]);
    }

    public function clear()
    {
        DB::table('orders')->delete();
        DB::table('order_items')->delete();
        DB::table('tables')->delete();
        DB::table('menu_categories')->delete();
        DB::table('menu_items')->delete();
        DB::table('customers')->delete();
        DB::table('inventory_items')->delete();
        
        return response()->json(['success' => true, 'message' => 'All demo data cleared']);
    }
}