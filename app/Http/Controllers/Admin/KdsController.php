<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KdsController extends Controller
{
    public function index()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $pendingOrders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'pending')
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'asc')
            ->limit(20)
            ->get();
            
        $preparingOrders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'preparing')
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'asc')
            ->limit(20)
            ->get();
            
        $readyOrders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'ready')
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.completed_at', 'asc')
            ->limit(20)
            ->get();
        
        $stats = [
            'pending' => $pendingOrders->count(),
            'preparing' => $preparingOrders->count(),
            'ready' => $readyOrders->count(),
        ];
        
        return view('admin.kds.index', compact('pendingOrders', 'preparingOrders', 'readyOrders', 'stats'));
    }

    public function getOrders()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $orders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->whereIn('orders.status', ['pending', 'preparing', 'ready'])
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'asc')
            ->get();
        
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')->where('order_id', $order->id)->get();
        }
        
        return response()->json($orders);
    }

    public function getOrdersApi()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $orders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->whereIn('orders.status', ['pending', 'preparing', 'ready'])
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'asc')
            ->get();
        
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')->where('order_id', $order->id)->get();
            // Convert to Unix timestamps for JavaScript
            $order->created_at_timestamp = strtotime($order->created_at);
            $order->updated_at_timestamp = strtotime($order->updated_at);
        }
        
        return response()->json($orders);
    }

    public function startPreparing($id)
    {
        DB::beginTransaction();
        try {
            DB::table('orders')->where('id', $id)->update([
                'status' => 'preparing',
                'updated_at' => now(),
            ]);
            
            DB::table('kds_orders')->where('order_id', $id)->update([
                'status' => 'preparing',
                'started_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function markReady($id)
    {
        DB::beginTransaction();
        try {
            DB::table('orders')->where('id', $id)->update([
                'status' => 'ready',
                'updated_at' => now(),
            ]);
            
            DB::table('kds_orders')->where('order_id', $id)->update([
                'status' => 'ready',
                'ready_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function markServed($id)
    {
        DB::beginTransaction();
        try {
            DB::table('orders')->where('id', $id)->update([
                'status' => 'served',
                'completed_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('kds_orders')->where('order_id', $id)->update([
                'status' => 'served',
                'updated_at' => now(),
            ]);
            
            // Free up the table
            $order = DB::table('orders')->find($id);
            if ($order->table_id) {
                DB::table('tables')->where('id', $order->table_id)->update([
                    'status' => 'available',
                    'updated_at' => now()
                ]);
            }
            
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function dispatchOrder($id)
    {
        DB::beginTransaction();
        try {
            DB::table('orders')->where('id', $id)->update([
                'status' => 'completed',
                'completed_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('kds_orders')->where('order_id', $id)->update([
                'status' => 'completed',
                'updated_at' => now(),
            ]);
            
DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function updateItemStatus(Request $request)
    {
        DB::table('order_items')->where('id', $request->item_id)->update([
            'status' => $request->status,
            'completed_at' => $request->status === 'completed' ? now() : null,
            'updated_at' => now(),
        ]);
        
        $completedItems = DB::table('order_items')->where('order_id', $request->order_id)->where('status', '!=', 'completed')->count();
        
        if ($completedItems === 0) {
            DB::table('orders')->where('id', $request->order_id)->update([
                'status' => 'ready',
                'kitchen_completed_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    public function bumpItem(Request $request)
    {
        $item = DB::table('order_items')->find($request->item_id);
        
        $newStatus = $item->status === 'pending' ? 'preparing' : ($item->status === 'preparing' ? 'completed' : 'completed');
        
        DB::table('order_items')->where('id', $request->item_id)->update([
            'status' => $newStatus,
            'completed_at' => $newStatus === 'completed' ? now() : null,
            'updated_at' => now(),
        ]);
        
        $orderId = $item->order_id;
        $pendingItems = DB::table('order_items')->where('order_id', $orderId)->where('status', 'pending')->count();
        $preparingItems = DB::table('order_items')->where('order_id', $orderId)->where('status', 'preparing')->count();
        
        if ($pendingItems === 0 && $preparingItems === 0) {
            DB::table('orders')->where('id', $orderId)->update([
                'status' => 'ready',
                'kitchen_completed_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('kds_orders')->where('order_id', $orderId)->update([
                'status' => 'ready',
                'completed_at' => now(),
                'updated_at' => now(),
            ]);
        } elseif ($pendingItems === 0) {
            DB::table('orders')->where('id', $orderId)->update([
                'status' => 'preparing',
                'kitchen_started_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true]);
    }

    public function cancelOrder($id)
    {
        DB::table('orders')->where('id', $id)->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => 'Cancelled by kitchen',
            'updated_at' => now(),
        ]);
        
        DB::table('kds_orders')->where('order_id', $id)->update([
            'status' => 'cancelled',
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function getOrderItems($orderId)
    {
        $items = DB::table('order_items')->where('order_id', $orderId)->get();
        return response()->json($items);
    }

    public function addItemNote(Request $request, $itemId)
    {
        DB::table('order_items')->where('id', $itemId)->update([
            'item_notes' => $request->notes,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function refreshOrders()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $orders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->whereIn('orders.status', ['pending', 'preparing', 'ready'])
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'asc')
            ->get();
        
        $orderIds = $orders->pluck('id')->toArray();
        
        if (!empty($orderIds)) {
            $items = DB::table('order_items')->whereIn('order_id', $orderIds)->get();
            $itemsByOrder = $items->groupBy('order_id');
            
            foreach ($orders as $order) {
                $order->items = $itemsByOrder[$order->id] ?? [];
            }
        }
        
        return response()->json($orders);
    }

    public function priorityOrder($id)
    {
        DB::table('kds_orders')->where('order_id', $id)->update([
            'priority' => 'high',
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function getStats()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $stats = [
            'pending' => DB::table('orders')->where('outlet_id', $outletId)->where('status', 'pending')->count(),
            'preparing' => DB::table('orders')->where('outlet_id', $outletId)->where('status', 'preparing')->count(),
            'ready' => DB::table('orders')->where('outlet_id', $outletId)->where('status', 'ready')->count(),
            'completed_today' => DB::table('orders')->where('outlet_id', $outletId)->whereDate('completed_at', today())->count(),
            'avg_prep_time' => DB::table('orders')->where('outlet_id', $outletId)->whereDate('completed_at', today())
                ->whereNotNull('kitchen_started_at')->whereNotNull('kitchen_completed_at')
                ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, kitchen_started_at, kitchen_completed_at)) as avg_time')
                ->value('avg_time') ?? 0,
        ];
        
        return response()->json($stats);
    }
}