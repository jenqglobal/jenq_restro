<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RestroSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('tenants')->insertGetId([
            'name' => 'JenQ Restro',
            'slug' => 'jenq-restro',
            'email' => 'admin@jenq.com',
            'phone' => '+91 98765 43210',
            'status' => 'active',
            'plan' => 'pro',
            'created_at' => $now, 'updated_at' => $now
        ]);

        DB::table('outlets')->insertGetId([
            'tenant_id' => 1,
            'name' => 'JenQ Main Restaurant',
            'slug' => 'jenq-main',
            'address' => '123 Food Street, Mumbai',
            'city' => 'Mumbai',
            'phone' => '+91 98765 43210',
            'email' => 'main@jenq.com',
            'status' => 'active',
            'created_at' => $now, 'updated_at' => $now
        ]);

        DB::table('roles')->insert([
            ['tenant_id' => 1, 'name' => 'Owner', 'slug' => 'owner', 'description' => 'Full access', 'level' => 'owner', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('permissions')->insert([
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manage Orders', 'slug' => 'manage_orders', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manage Menu', 'slug' => 'manage_menu', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manage Inventory', 'slug' => 'manage_inventory', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('users')->insert([
            'name' => 'Admin Owner',
            'email' => 'admin@jenq.com',
            'password' => Hash::make('password'),
            'phone' => '+91 98765 43210',
            'is_active' => 1,
            'outlet_id' => 1,
            'role_id' => 1,
            'created_at' => $now, 'updated_at' => $now
        ]);

        DB::table('tables')->insert([
            ['outlet_id' => 1, 'table_number' => 'T1', 'capacity' => 2, 'position_x' => 50, 'position_y' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T2', 'capacity' => 2, 'position_x' => 150, 'position_y' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T3', 'capacity' => 4, 'position_x' => 250, 'position_y' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T4', 'capacity' => 4, 'position_x' => 50, 'position_y' => 150, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T5', 'capacity' => 4, 'position_x' => 150, 'position_y' => 150, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T6', 'capacity' => 6, 'position_x' => 250, 'position_y' => 150, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T7', 'capacity' => 6, 'position_x' => 50, 'position_y' => 250, 'created_at' => $now, 'updated_at' => $now],
            ['outlet_id' => 1, 'table_number' => 'T8', 'capacity' => 8, 'position_x' => 150, 'position_y' => 250, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $categoryIds = [];
        $categories = [['Starters', 'starters'], ['Main Course', 'main-course'], ['Biryani', 'biryani'], ['Fast Food', 'fast-food'], ['Beverages', 'beverages'], ['Desserts', 'desserts']];
        foreach ($categories as $i => $cat) {
            $categoryIds[] = DB::table('menu_categories')->insertGetId([
                'outlet_id' => 1, 'name' => $cat[0], 'slug' => $cat[1], 'sort_order' => $i + 1, 'created_at' => $now, 'updated_at' => $now
            ]);
        }

        $menuItems = [
            [1, 'Veg Pakoda', 120], [1, 'Paneer Tikka', 250], [1, 'Chicken Seekh Kebab', 280],
            [2, 'Butter Chicken', 350], [2, 'Palak Paneer', 280], [2, 'Dal Makhani', 220], [2, 'Chicken Masala', 380],
            [3, 'Chicken Biryani', 320], [3, 'Mutton Biryani', 450], [3, 'Veg Biryani', 250], [3, 'Jeera Rice', 150],
            [4, 'Margherita Pizza', 299], [4, 'Chicken Burger', 199], [4, 'French Fries', 120],
            [5, 'Masala Chai', 40], [5, 'Cold Coffee', 120], [5, 'Fresh Lime Soda', 80], [5, 'Water Bottle', 20],
            [6, 'Gulab Jamun', 80], [6, 'Ice Cream', 100],
        ];
        foreach ($menuItems as $item) {
            DB::table('menu_items')->insert([
                'outlet_id' => 1, 'category_id' => $categoryIds[$item[0] - 1], 'name' => $item[1], 'slug' => strtolower(str_replace(' ', '-', $item[1])), 
                'price' => $item[2], 'preparation_time' => 15, 'created_at' => $now, 'updated_at' => $now
            ]);
        }

        $inventoryItems = [
            ['Rice', 'kg', 50, 10, 40], ['Wheat Flour', 'kg', 30, 5, 30], ['Chicken', 'kg', 20, 5, 180],
            ['Paneer', 'kg', 10, 3, 250], ['Onions', 'kg', 25, 5, 25], ['Tomatoes', 'kg', 20, 5, 30],
            ['Potatoes', 'kg', 30, 10, 20], ['Oil', 'L', 15, 3, 150], ['Ghee', 'kg', 5, 2, 450], ['Spices Mix', 'kg', 8, 2, 500],
        ];
        foreach ($inventoryItems as $item) {
            DB::table('inventory_items')->insert([
                'outlet_id' => 1, 'name' => $item[0], 'slug' => strtolower(str_replace(' ', '-', $item[0])), 'unit' => $item[1], 
                'current_stock' => $item[2], 'min_stock_level' => $item[3], 'cost_price' => $item[4], 
                'created_at' => $now, 'updated_at' => $now
            ]);
        }

        DB::table('vendors')->insert([
            ['tenant_id' => 1, 'name' => 'Fresh Vegetables Co.', 'contact_person' => 'Raj Kumar', 'phone' => '+91 98765 11111', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('customers')->insert([
            ['tenant_id' => 1, 'name' => 'Rahul Sharma', 'phone' => '+91 98765 10001', 'email' => 'rahul@email.com', 
             'city' => 'Mumbai', 'loyalty_points' => 500, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('taxes')->insert([
            'tenant_id' => 1, 'name' => 'GST', 'slug' => 'gst', 'type' => 'percentage', 'rate' => 18, 
            'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
        ]);

        $this->command->info('Database seeded successfully!');
    }
}