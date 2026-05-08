<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $query = DB::table('inventory_items')->where('outlet_id', $outletId);
        
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->low_stock) {
            $query->whereRaw('current_stock <= min_stock_level');
        }
        
        $items = $query->orderBy('name')->paginate(20);
        
        $stats = [
            'total_items' => DB::table('inventory_items')->where('outlet_id', $outletId)->count(),
            'low_stock' => DB::table('inventory_items')->where('outlet_id', $outletId)->whereRaw('current_stock <= min_stock_level')->count(),
            'out_of_stock' => DB::table('inventory_items')->where('outlet_id', $outletId)->where('current_stock', '<=', 0)->count(),
            'total_value' => DB::table('inventory_items')->where('outlet_id', $outletId)->sum(DB::raw('current_stock * cost_price')),
        ];
        
        return view('admin.inventory.index', compact('items', 'stats'));
    }

    public function create()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $vendors = DB::table('vendors')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        $categories = DB::table('inventory_categories')->where('outlet_id', $outletId)->get();
        
        return view('admin.inventory.create', compact('vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('inventory_items')->insert([
            'outlet_id' => $outletId,
            'category_id' => $request->category_id,
            'vendor_id' => $request->vendor_id,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'sku' => $request->sku,
            'unit' => $request->unit,
            'current_stock' => $request->current_stock ?? 0,
            'min_stock_level' => $request->min_stock_level ?? 10,
            'max_stock_level' => $request->max_stock_level ?? 100,
            'cost_price' => $request->cost_price ?? 0,
            'selling_price' => $request->selling_price ?? 0,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Item created']);
    }

    public function show($id)
    {
        $item = DB::table('inventory_items')->find($id);
        $transactions = DB::table('stock_transactions')
            ->where('item_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return response()->json(compact('item', 'transactions'));
    }

    public function update(Request $request, $id)
    {
        DB::table('inventory_items')->where('id', $id)->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'vendor_id' => $request->vendor_id,
            'sku' => $request->sku,
            'unit' => $request->unit,
            'min_stock_level' => $request->min_stock_level,
            'max_stock_level' => $request->max_stock_level,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Item updated']);
    }

    public function destroy($id)
    {
        DB::table('inventory_items')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true, 'message' => 'Item deleted']);
    }

    public function stockIn(Request $request)
    {
        DB::beginTransaction();
        try {
            $item = DB::table('inventory_items')->find($request->item_id);
            
            DB::table('inventory_items')->where('id', $request->item_id)->update([
                'current_stock' => $item->current_stock + $request->quantity,
                'updated_at' => now(),
            ]);
            
            DB::table('stock_transactions')->insert([
                'item_id' => $request->item_id,
                'outlet_id' => $item->outlet_id,
                'transaction_type' => 'in',
                'quantity' => $request->quantity,
                'previous_stock' => $item->current_stock,
                'new_stock' => $item->current_stock + $request->quantity,
                'unit_price' => $request->unit_price ?? $item->cost_price,
                'total_price' => ($request->quantity * ($request->unit_price ?? $item->cost_price)),
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Stock added successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function stockOut(Request $request)
    {
        DB::beginTransaction();
        try {
            $item = DB::table('inventory_items')->find($request->item_id);
            
            if ($item->current_stock < $request->quantity) {
                return response()->json(['error' => 'Insufficient stock'], 400);
            }
            
            DB::table('inventory_items')->where('id', $request->item_id)->update([
                'current_stock' => $item->current_stock - $request->quantity,
                'updated_at' => now(),
            ]);
            
            DB::table('stock_transactions')->insert([
                'item_id' => $request->item_id,
                'outlet_id' => $item->outlet_id,
                'transaction_type' => 'out',
                'quantity' => $request->quantity,
                'previous_stock' => $item->current_stock,
                'new_stock' => $item->current_stock - $request->quantity,
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Stock removed successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function adjustStock(Request $request)
    {
        $item = DB::table('inventory_items')->find($request->item_id);
        
        DB::table('stock_transactions')->insert([
            'item_id' => $request->item_id,
            'outlet_id' => $item->outlet_id,
            'transaction_type' => 'adjust',
            'quantity' => $request->new_quantity - $item->current_stock,
            'previous_stock' => $item->current_stock,
            'new_stock' => $request->new_quantity,
            'notes' => 'Adjustment: ' . $request->reason,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        DB::table('inventory_items')->where('id', $request->item_id)->update([
            'current_stock' => $request->new_quantity,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function getLowStock()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $items = DB::table('inventory_items')
            ->where('outlet_id', $outletId)
            ->whereRaw('current_stock <= min_stock_level')
            ->orderBy('current_stock', 'asc')
            ->get();
        
        return response()->json($items);
    }

    public function getTransactions(Request $request)
    {
        $transactions = DB::table('stock_transactions')
            ->where('item_id', $request->item_id)
            ->orderBy('created_at', 'desc')
            ->paginate(50);
        
        return view('admin.inventory.transactions', compact('transactions'));
    }

    public function createPurchaseOrder(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $poNumber = 'PO-' . date('Ym') . '-' . str_pad(DB::table('purchase_orders')->whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        $poId = DB::table('purchase_orders')->insertGetId([
            'outlet_id' => $outletId,
            'vendor_id' => $request->vendor_id,
            'po_number' => $poNumber,
            'status' => 'pending',
            'expected_date' => $request->expected_date,
            'notes' => $request->notes,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        foreach ($request->items as $item) {
            DB::table('purchase_order_items')->insert([
                'purchase_order_id' => $poId,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true, 'po_number' => $poNumber]);
    }

    public function purchaseOrders()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $orders = DB::table('purchase_orders')
            ->leftJoin('vendors', 'purchase_orders.vendor_id', '=', 'vendors.id')
            ->where('purchase_orders.outlet_id', $outletId)
            ->select('purchase_orders.*', 'vendors.name as vendor_name')
            ->orderBy('purchase_orders.created_at', 'desc')
            ->paginate(20);
        
        return view('admin.inventory.purchase-orders', compact('orders'));
    }

    public function receivePurchaseOrder($id)
    {
        $order = DB::table('purchase_orders')->find($id);
        $items = DB::table('purchase_order_items')->where('purchase_order_id', $id)->get();
        
        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                $inventoryItem = DB::table('inventory_items')->find($item->item_id);
                
                DB::table('inventory_items')->where('id', $item->item_id)->update([
                    'current_stock' => $inventoryItem->current_stock + $item->quantity,
                    'cost_price' => $item->unit_price,
                    'updated_at' => now(),
                ]);
                
                DB::table('stock_transactions')->insert([
                    'item_id' => $item->item_id,
                    'outlet_id' => $order->outlet_id,
                    'transaction_type' => 'in',
                    'quantity' => $item->quantity,
                    'previous_stock' => $inventoryItem->current_stock,
                    'new_stock' => $inventoryItem->current_stock + $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->quantity * $item->unit_price,
                    'reference_number' => $order->po_number,
                    'notes' => 'Purchase Order Received',
                    'user_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            DB::table('purchase_orders')->where('id', $id)->update([
                'status' => 'received',
                'received_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function vendors()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $vendors = DB::table('vendors')->where('outlet_id', $outletId)->paginate(20);
        
        return view('admin.inventory.vendors', compact('vendors'));
    }

    public function createVendor(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('vendors')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'contact_person' => $request->contact_person,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'gstin' => $request->gstin,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function updateVendor(Request $request, $id)
    {
        DB::table('vendors')->where('id', $id)->update([
            'name' => $request->name,
            'contact_person' => $request->contact_person,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'gstin' => $request->gstin,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deleteVendor($id)
    {
        DB::table('vendors')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function categories()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $categories = DB::table('inventory_categories')->where('outlet_id', $outletId)->get();
        
        return response()->json($categories);
    }

    public function createCategory(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('inventory_categories')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function consumptionReport(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $query = DB::table('stock_transactions')
            ->where('outlet_id', $outletId)
            ->where('transaction_type', 'out');
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $consumption = $query
            ->select('item_id', DB::raw('SUM(quantity) as total_consumed'), DB::raw('SUM(total_price) as total_value'))
            ->groupBy('item_id')
            ->get();
        
        return view('admin.inventory.consumption', compact('consumption'));
    }

    public function autoDeductStock($orderId)
    {
        $order = DB::table('orders')->find($orderId);
        $orderItems = DB::table('order_items')->where('order_id', $orderId)->get();
        
        foreach ($orderItems as $orderItem) {
            $menuItem = DB::table('menu_items')->find($orderItem->menu_item_id);
            
            if ($menuItem->inventory_item_id) {
                $inventoryItem = DB::table('inventory_items')->find($menuItem->inventory_item_id);
                
                if ($inventoryItem && $inventoryItem->current_stock >= $orderItem->quantity) {
                    DB::table('inventory_items')->where('id', $inventoryItem->id)->update([
                        'current_stock' => $inventoryItem->current_stock - $orderItem->quantity,
                        'updated_at' => now(),
                    ]);
                    
                    DB::table('stock_transactions')->insert([
                        'item_id' => $inventoryItem->id,
                        'outlet_id' => $order->outlet_id,
                        'transaction_type' => 'out',
                        'quantity' => $orderItem->quantity,
                        'previous_stock' => $inventoryItem->current_stock,
                        'new_stock' => $inventoryItem->current_stock - $orderItem->quantity,
                        'reference_number' => $order->order_number,
                        'notes' => 'Auto-deducted from order',
                        'user_id' => $order->user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            
            $recipe = DB::table('recipes')->where('menu_item_id', $menuItem->id)->get();
            foreach ($recipe as $ingredient) {
                $invItem = DB::table('inventory_items')->find($ingredient->inventory_item_id);
                
                $consumedQty = $ingredient->quantity * $orderItem->quantity;
                
                if ($invItem && $invItem->current_stock >= $consumedQty) {
                    DB::table('inventory_items')->where('id', $invItem->id)->update([
                        'current_stock' => $invItem->current_stock - $consumedQty,
                        'updated_at' => now(),
                    ]);
                    
                    DB::table('stock_transactions')->insert([
                        'item_id' => $invItem->id,
                        'outlet_id' => $order->outlet_id,
                        'transaction_type' => 'out',
                        'quantity' => $consumedQty,
                        'previous_stock' => $invItem->current_stock,
                        'new_stock' => $invItem->current_stock - $consumedQty,
                        'reference_number' => $order->order_number,
                        'notes' => 'Recipe deduction for ' . $menuItem->name,
                        'user_id' => $order->user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        
        return true;
    }
}