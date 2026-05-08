<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TableController extends Controller
{
    public function index()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $tables = DB::table('tables')->where('outlet_id', $outletId)->orderBy('table_number')->get();
        $activeOrders = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready', 'served'])
            ->get();
        $staff = DB::table('users')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        $menuItems = DB::table('menu_items')->where('outlet_id', $outletId)->where('is_available', 1)->orderBy('name')->limit(30)->get();
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->where('is_active', 1)->orderBy('sort_order')->get();
        
        return view('admin.tables.index', compact('tables', 'activeOrders', 'staff', 'menuItems', 'categories'));
    }

    public function store(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('tables')->insert([
            'outlet_id' => $outletId,
            'table_number' => $request->table_number,
            'capacity' => $request->capacity,
            'shape' => $request->shape ?? 'square',
            'status' => 'available',
            'position_x' => $request->position_x ?? rand(10, 90),
            'position_y' => $request->position_y ?? rand(10, 90),
            'section' => $request->section ?? 'main',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Table created']);
    }

    public function update(Request $request, $id)
    {
        DB::table('tables')->where('id', $id)->update([
            'table_number' => $request->table_number,
            'capacity' => $request->capacity,
            'shape' => $request->shape,
            'section' => $request->section,
            'status' => $request->status,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Table updated']);
    }

    public function destroy($id)
    {
        DB::table('tables')->where('id', $id)->update(['is_active' => 0, 'updated_at' => now()]);
        return response()->json(['success' => true, 'message' => 'Table deleted']);
    }

    public function updateLayout(Request $request)
    {
        foreach ($request->tables as $table) {
            DB::table('tables')->where('id', $table['id'])->update([
                'position_x' => $table['position_x'],
                'position_y' => $table['position_y'],
                'updated_at' => now(),
            ]);
        }
        return response()->json(['success' => true]);
    }

    public function assignWaiter(Request $request, $id)
    {
        DB::table('tables')->where('id', $id)->update([
            'waiter_id' => $request->waiter_id,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function reserveTable(Request $request, $id)
    {
        DB::table('tables')->where('id', $id)->update([
            'status' => 'reserved',
            'reserved_by' => $request->customer_name,
            'reserved_phone' => $request->phone,
            'reserved_at' => now(),
            'reservation_time' => $request->reservation_time,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function releaseTable($id)
    {
        DB::table('tables')->where('id', $id)->update([
            'status' => 'available',
            'waiter_id' => null,
            'reserved_by' => null,
            'reserved_phone' => null,
            'reserved_at' => null,
            'reservation_time' => null,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function mergeTables(Request $request)
    {
        $tableIds = $request->table_ids;
        
        $newTableNumber = 'M-' . implode('-', $tableIds);
        
        DB::table('tables')->whereIn('id', $tableIds)->update([
            'status' => 'merged',
            'merged_with' => json_encode($tableIds),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'table_number' => $newTableNumber]);
    }

    public function unmergeTables($id)
    {
        $table = DB::table('tables')->find($id);
        $mergedIds = json_decode($table->merged_with ?? '[]');
        
        DB::table('tables')->whereIn('id', $mergedIds)->update([
            'status' => 'available',
            'merged_with' => null,
            'updated_at' => now(),
        ]);
        
        DB::table('tables')->where('id', $id)->delete();
        
        return response()->json(['success' => true]);
    }

    public function getTableStatus($id)
    {
        $table = DB::table('tables')->find($id);
        $order = DB::table('orders')
            ->where('table_id', $id)
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready', 'served'])
            ->first();
        $waiter = $table->waiter_id ? DB::table('users')->find($table->waiter_id) : null;
        
        return response()->json(compact('table', 'order', 'waiter'));
    }

    public function getActiveOrders()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $orders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->leftJoin('users as waiters', 'tables.waiter_id', '=', 'waiters.id')
            ->where('orders.outlet_id', $outletId)
            ->whereIn('orders.status', ['pending', 'confirmed', 'preparing', 'ready', 'served'])
            ->select('orders.*', 'tables.table_number', 'waiters.name as waiter_name')
            ->orderBy('orders.created_at', 'desc')
            ->get();
        
        return response()->json($orders);
    }

    public function updateTableStatus(Request $request, $id)
    {
        DB::table('tables')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function liveStatus()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $stats = [
            'available' => DB::table('tables')->where('outlet_id', $outletId)->where('status', 'available')->count(),
            'occupied' => DB::table('tables')->where('outlet_id', $outletId)->where('status', 'occupied')->count(),
            'reserved' => DB::table('tables')->where('outlet_id', $outletId)->where('status', 'reserved')->count(),
            'total' => DB::table('tables')->where('outlet_id', $outletId)->count(),
        ];
        
        return response()->json($stats);
    }
}