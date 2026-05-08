<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $categories = DB::table('menu_categories')
            ->where('outlet_id', $outletId)
            ->orderBy('sort_order')
            ->get();
        
        foreach ($categories as $category) {
            $category->item_count = DB::table('menu_items')->where('category_id', $category->id)->count();
            $category->available_count = DB::table('menu_items')->where('category_id', $category->id)->where('is_available', 1)->count();
        }
        
        return view('admin.menu.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.menu.category-create');
    }

    public function storeCategory(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $maxOrder = DB::table('menu_categories')->where('outlet_id', $outletId)->max('sort_order') ?? 0;
        
        DB::table('menu_categories')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description,
            'image' => $request->image,
            'sort_order' => $maxOrder + 1,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function updateCategory(Request $request, $id)
    {
        DB::table('menu_categories')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $request->image,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deleteCategory($id)
    {
        DB::table('menu_categories')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function reorderCategories(Request $request)
    {
        foreach ($request->categories as $index => $catId) {
            DB::table('menu_categories')->where('id', $catId)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function items($categoryId)
    {
        // Return JSON for AJAX calls
        $items = DB::table('menu_items')
            ->where('category_id', $categoryId)
            ->orderBy('name')
            ->get();
        
        return response()->json($items);
    }

    public function allItems(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $query = DB::table('menu_items')->where('outlet_id', $outletId);
        
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->out_of_stock) {
            $query->where('is_available', 0);
        }
        
        $items = $query->orderBy('name')->paginate(20);
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        
        return view('admin.menu.all-items', compact('items', 'categories'));
    }

    public function createItem(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        $inventoryItems = DB::table('inventory_items')->where('outlet_id', $outletId)->get();
        
        return view('admin.menu.item-create', compact('categories', 'inventoryItems'));
    }

    public function storeItem(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('menu_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'compare_price' => $request->compare_price,
            'image' => $request->image,
            'preparation_time' => $request->preparation_time ?? 15,
            'has_variants' => $request->has_variants ?? 0,
            'variants' => $request->variants ? json_encode($request->variants) : null,
            'is_available' => 1,
            'is_featured' => $request->is_featured ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function showItem($id)
    {
        $item = DB::table('menu_items')->find($id);
        return response()->json($item);
    }

    public function editItem($id)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $item = DB::table('menu_items')->find($id);
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        
        return view('admin.menu.item-edit', compact('item', 'categories'));
    }

    public function updateItem(Request $request, $id)
    {
        DB::table('menu_items')->where('id', $id)->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'cost_price' => $request->cost_price ?? 0,
            'image' => $request->image,
            'preparation_time' => $request->preparation_time,
            'is_featured' => $request->is_featured ? 1 : 0,
            'is_available' => $request->is_available ? 1 : 0,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function toggleAvailability($id)
    {
        $item = DB::table('menu_items')->find($id);
        DB::table('menu_items')->where('id', $id)->update([
            'is_available' => !$item->is_available,
            'updated_at' => now()
        ]);
        return response()->json(['success' => true, 'available' => !$item->is_available]);
    }

    public function deleteItem($id)
    {
        DB::table('menu_items')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function duplicateItem($id)
    {
        $item = DB::table('menu_items')->find($id);
        
        DB::table('menu_items')->insert([
            'outlet_id' => $item->outlet_id,
            'category_id' => $item->category_id,
            'name' => $item->name . ' (Copy)',
            'slug' => \Illuminate\Support\Str::slug($item->name) . '-copy',
            'description' => $item->description,
            'price' => $item->price,
            'compare_price' => $item->compare_price,
            'image' => $item->image,
            'preparation_time' => $item->preparation_time,
            'is_available' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function bulkUpdate(Request $request)
    {
        foreach ($request->items as $data) {
            DB::table('menu_items')->where('id', $data['id'])->update([
                'category_id' => $data['category_id'],
                'price' => $data['price'],
                'is_available' => $data['is_available'],
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    public function setRecipe(Request $request, $menuItemId)
    {
        DB::table('recipes')->where('menu_item_id', $menuItemId)->delete();
        
        foreach ($request->ingredients as $ingredient) {
            DB::table('recipes')->insert([
                'menu_item_id' => $menuItemId,
                'inventory_item_id' => $ingredient['inventory_item_id'],
                'quantity' => $ingredient['quantity'],
                'unit' => $ingredient['unit'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    public function getRecipe($menuItemId)
    {
        $recipe = DB::table('recipes')
            ->leftJoin('inventory_items', 'recipes.inventory_item_id', '=', 'inventory_items.id')
            ->where('recipes.menu_item_id', $menuItemId)
            ->select('recipes.*', 'inventory_items.name as item_name', 'inventory_items.unit as item_unit', 'inventory_items.current_stock')
            ->get();
        
        return response()->json($recipe);
    }

    public function comboMeals()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $combos = DB::table('combo_meals')->where('outlet_id', $outletId)->get();
        
        return view('admin.menu.combos', compact('combos'));
    }

    public function createCombo(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('combo_meals')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'items' => json_encode($request->items),
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function updateCombo(Request $request, $id)
    {
        DB::table('combo_meals')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'items' => json_encode($request->items),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deleteCombo($id)
    {
        DB::table('combo_meals')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function dynamicPricing(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('dynamic_pricing')->insert([
            'outlet_id' => $outletId,
            'menu_item_id' => $request->menu_item_id,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price_modifier' => $request->price_modifier,
            'modifier_type' => $request->modifier_type,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function toggleCategory($id)
    {
        $category = DB::table('menu_categories')->find($id);
        DB::table('menu_categories')->where('id', $id)->update([
            'is_active' => !$category->is_active,
            'updated_at' => now()
        ]);
        return response()->json(['success' => true]);
    }

    public function popularItems()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $items = DB::table('menu_items')
            ->where('outlet_id', $outletId)
            ->where('is_featured', 1)
            ->get();
        
        return view('admin.menu.popular', compact('items'));
    }
}