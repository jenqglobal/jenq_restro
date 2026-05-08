<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenqSeeder extends Seeder
{
    public function run()
    {
        $outletId = 1;

        // Add missing columns
        DB::statement('ALTER TABLE payments ADD COLUMN outlet_id INT DEFAULT 1');
        DB::statement('ALTER TABLE customers ADD COLUMN outlet_id BIGINT DEFAULT 1');
        DB::statement('ALTER TABLE customers ADD COLUMN wallet_balance DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE tables ADD COLUMN reserved_by VARCHAR(255)');
        DB::statement('ALTER TABLE tables ADD COLUMN reserved_phone VARCHAR(50)');
        DB::statement('ALTER TABLE tables ADD COLUMN reservation_time VARCHAR(50)');

        // Categories
        DB::table('menu_categories')->insert([
            'outlet_id' => $outletId,
            'name' => 'Burgers',
            'is_active' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_categories')->insert([
            'outlet_id' => $outletId,
            'name' => 'Pizza',
            'is_active' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_categories')->insert([
            'outlet_id' => $outletId,
            'name' => 'Drinks',
            'is_active' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_categories')->insert([
            'outlet_id' => $outletId,
            'name' => 'Desserts',
            'is_active' => 1,
            'created_at' => now()
        ]);

        // Get category IDs
        $cat1 = 1;
        $cat2 = 2;
        $cat3 = 3;
        $cat4 = 4;

        // Menu items - Burgers
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat1,
            'name' => 'Classic Burger',
            'price' => 8.99,
            'is_available' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat1,
            'name' => 'Cheese Burger',
            'price' => 9.99,
            'is_available' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat1,
            'name' => 'Bacon Burger',
            'price' => 11.99,
            'is_available' => 1,
            'created_at' => now()
        ]);

        // Pizza
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat2,
            'name' => 'Margherita Pizza',
            'price' => 12.99,
            'is_available' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat2,
            'name' => 'Pepperoni Pizza',
            'price' => 14.99,
            'is_available' => 1,
            'created_at' => now()
        ]);

        // Drinks
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat3,
            'name' => 'Cola',
            'price' => 2.50,
            'is_available' => 1,
            'created_at' => now()
        ]);
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $cat3,
            'name' => 'Lemonade',
            'price' => 2.99,
            'is_available' => 1,
            'created_at' => now()
        ]);

        // Tables 1-10
        for ($i = 1; $i <= 10; $i++) {
            DB::table('tables')->insert([
                'outlet_id' => $outletId,
                'table_number' => $i,
                'capacity' => 4,
                'status' => 'available',
                'created_at' => now()
            ]);
        }

        // Admin user
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@jenq.com',
            'password' => bcrypt('password'),
            'outlet_id' => $outletId,
            'role' => 'owner',
            'is_active' => 1,
            'created_at' => now()
        ]);

        echo "Sample data seeded!\n";
    }
}