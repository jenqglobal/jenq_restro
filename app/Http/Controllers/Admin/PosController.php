<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $tables = DB::table('tables')->where('outlet_id', $outletId)->orderBy('table_number')->get();
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->where('is_active', 1)->orderBy('sort_order')->get();
        $menuItems = DB::table('menu_items')->where('outlet_id', $outletId)->where('is_available', 1)->orderBy('name')->get();
        $taxes = DB::table('taxes')->where('tenant_id', Auth::user()->tenant_id ?? 1)->where('is_active', 1)->get();
            
        return view('admin.pos.index', compact('tables', 'categories', 'menuItems', 'taxes'));
    }

    public function createOrder(Request $request)
    {
        DB::beginTransaction();
        try {
            $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
            $countToday = DB::table('orders')->whereDate('order_date', today())->where('outlet_id', $outletId)->count();
            $orderNumber = 'ORD-' . date('Ym') . date('d') . '-' . str_pad($countToday + 1, 4, '0', STR_PAD_LEFT);
            
            $subtotal = 0;
            $itemsArray = is_array($request->items) ? $request->items : [];
            foreach ($itemsArray as $item) {
                $qty = isset($item['quantity']) ? $item['quantity'] : 1;
                $price = isset($item['price']) ? $item['price'] : 0;
                $subtotal += ($qty * $price);
            }
            
            $taxAmount = $subtotal * 0.18;
            $discountAmount = isset($request->discount_amount) ? $request->discount_amount : 0;
            $total = $subtotal + $taxAmount - $discountAmount;
            
            $orderId = DB::table('orders')->insertGetId([
                'outlet_id' => $outletId,
                'table_id' => $request->table_id,
                'user_id' => Auth::id(),
                'customer_id' => $request->customer_id,
                'order_number' => $orderNumber,
                'order_type' => $request->order_type ?? 'dine-in',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total' => $total,
                'paid_amount' => 0,
                'change_amount' => 0,
                'delivery_address' => $request->delivery_address,
                'delivery_phone' => $request->customer_phone,
                'order_date' => now(),
                'notes' => $request->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            foreach ($itemsArray as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'menu_item_id' => $item['id'],
                    'item_name' => $item['name'],
                    'quantity' => isset($item['quantity']) ? $item['quantity'] : 1,
                    'unit_price' => isset($item['price']) ? $item['price'] : 0,
                    'total_price' => (isset($item['quantity']) ? $item['quantity'] : 1) * (isset($item['price']) ? $item['price'] : 0),
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            if ($request->order_type === 'dine-in' && $request->table_id) {
                DB::table('tables')->where('id', $request->table_id)->update(['status' => 'occupied', 'updated_at' => now()]);
            }
            
            DB::table('kds_orders')->insert([
                'order_id' => $orderId,
                'outlet_id' => $outletId,
                'table_id' => $request->table_id,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return response()->json(['success' => true, 'order_number' => $orderNumber, 'order_id' => $orderId]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function processPayment(Request $request)
    {
        DB::beginTransaction();
        try {
            $order = DB::table('orders')->find($request->order_id);
            $paidAmount = $order->paid_amount + $request->amount;
            $isFullPayment = $paidAmount >= $order->total;
            
            DB::table('orders')->where('id', $request->order_id)->update([
                'paid_amount' => $paidAmount,
                'change_amount' => $request->amount - $order->total,
                'status' => $isFullPayment ? 'completed' : $order->status,
                'completed_at' => $isFullPayment ? now() : null,
                'updated_at' => now(),
            ]);
            
            DB::table('payments')->insert([
                'order_id' => $request->order_id,
                'user_id' => Auth::id(),
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'transaction_id' => 'TXN-' . time() . rand(100, 999),
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            if ($isFullPayment && $order->table_id) {
                DB::table('tables')->where('id', $order->table_id)->update(['status' => 'available', 'updated_at' => now()]);
            }
            
            DB::commit();
            return response()->json(['success' => true, 'is_paid' => $isFullPayment]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancelOrder($id)
    {
        $order = DB::table('orders')->find($id);
        
        DB::table('orders')->where('id', $id)->update([
            'status' => 'cancelled',
            'completed_at' => now(),
            'updated_at' => now(),
        ]);
        
        if ($order->table_id) {
            DB::table('tables')->where('id', $order->table_id)->update(['status' => 'available', 'updated_at' => now()]);
        }
        
        DB::table('kds_orders')->where('order_id', $id)->update(['status' => 'cancelled', 'updated_at' => now()]);
        
        return response()->json(['success' => true]);
    }
}