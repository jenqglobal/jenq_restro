<?php

Route::get('/seed-sample', function () {
    // Create 8 tables
    for ($i = 1; $i <= 8; $i++) {
        DB::table('tables')->updateOrInsert(
            ['table_number' => 'T' . $i],
            ['outlet_id' => 1, 'table_number' => 'T' . $i, 'capacity' => 4, 'status' => 'available', 'created_at' => now(), 'updated_at' => now()]
        );
    }
    
    // Create categories
    $categories = ['Main Course', 'Starters', 'Beverages', 'Desserts'];
    foreach ($categories as $index => $name) {
        DB::table('menu_categories')->updateOrInsert(
            ['name' => $name],
            ['outlet_id' => 1, 'name' => $name, 'sort_order' => $index + 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
        );
    }
    
    // Create sample menu items
    $items = [
        ['Butter Chicken', 350, 'Main Course'],
        ['Paneer Masala', 280, 'Main Course'],
        ['Dal Makhani', 220, 'Main Course'],
        ['Jeera Rice', 150, 'Main Course'],
        ['Garlic Bread', 120, 'Starters'],
        ['Cheese Nachos', 180, 'Starters'],
        ['Masala Papad', 80, 'Starters'],
        ['Cola', 60, 'Beverages'],
        ['Lemon Soda', 80, 'Beverages'],
        ['Mango Lassi', 100, 'Beverages'],
    ];
    
    foreach ($items as $item) {
        $cat = DB::table('menu_categories')->where('name', $item[2])->first();
        if ($cat) {
            DB::table('menu_items')->updateOrInsert(
                ['name' => $item[0]],
                ['outlet_id' => 1, 'category_id' => $cat->id, 'name' => $item[0], 'price' => $item[1], 'is_available' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
    
    return response()->json(['message' => 'Sample data created!']);
});