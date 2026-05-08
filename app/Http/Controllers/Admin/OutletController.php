<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OutletController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id ?? session('tenant_id') ?? 1;
        
        $outlets = DB::table('outlets')->where('tenant_id', $tenantId)->get();
        
        foreach ($outlets as $outlet) {
            $outlet->today_sales = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereDate('order_date', today())
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            $outlet->today_orders = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereDate('order_date', today())
                ->where('status', '!=', 'cancelled')
                ->count();
            $outlet->total_tables = DB::table('tables')->where('outlet_id', $outlet->id)->count();
            $outlet->total_staff = DB::table('users')->where('outlet_id', $outlet->id)->where('is_active', 1)->count();
        }
        
        return view('admin.outlets.index', compact('outlets'));
    }

    public function create()
    {
        $tenantId = Auth::user()->tenant_id ?? session('tenant_id') ?? 1;
        
        return view('admin.outlets.create');
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id ?? session('tenant_id') ?? 1;
        
        DB::table('outlets')->insert([
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'phone' => $request->phone,
            'email' => $request->email,
            'gstin' => $request->gstin,
            'fssai' => $request->fssai,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'opening_time' => $request->opening_time,
            'closing_time' => $request->closing_time,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function show($id)
    {
        $outlet = DB::table('outlets')->find($id);
        
        $todayOrders = DB::table('orders')
            ->where('outlet_id', $id)
            ->whereDate('order_date', today())
            ->where('status', '!=', 'cancelled')
            ->count();
        
        $todaySales = DB::table('orders')
            ->where('outlet_id', $id)
            ->whereDate('order_date', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        
        $tables = DB::table('tables')->where('outlet_id', $id)->count();
        $staff = DB::table('users')->where('outlet_id', $id)->where('is_active', 1)->count();
        
        return view('admin.outlets.show', compact('outlet', 'todayOrders', 'todaySales', 'tables', 'staff'));
    }

    public function update(Request $request, $id)
    {
        DB::table('outlets')->where('id', $id)->update([
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'phone' => $request->phone,
            'email' => $request->email,
            'gstin' => $request->gstin,
            'fssai' => $request->fssai,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'opening_time' => $request->opening_time,
            'closing_time' => $request->closing_time,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        DB::table('outlets')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function switchOutlet(Request $request)
    {
        session(['current_outlet_id' => $request->outlet_id]);
        
        $outlet = DB::table('outlets')->find($request->outlet_id);
        session(['outlet_name' => $outlet->name]);
        
        return response()->json(['success' => true, 'outlet_name' => $outlet->name]);
    }

    public function transferStock(Request $request)
    {
        DB::beginTransaction();
        try {
            $fromOutlet = $request->from_outlet_id;
            $toOutlet = $request->to_outlet_id;
            
            foreach ($request->items as $item) {
                $itemFrom = DB::table('inventory_items')
                    ->where('inventory_item_id', $item['inventory_item_id'])
                    ->where('outlet_id', $fromOutlet)
                    ->first();
                
                if ($itemFrom && $itemFrom->current_stock >= $item['quantity']) {
                    DB::table('inventory_items')
                        ->where('inventory_item_id', $item['inventory_item_id'])
                        ->where('outlet_id', $fromOutlet)
                        ->update(['current_stock' => $itemFrom->current_stock - $item['quantity']]);
                    
                    $itemTo = DB::table('inventory_items')
                        ->where('inventory_item_id', $item['inventory_item_id'])
                        ->where('outlet_id', $toOutlet)
                        ->first();
                    
                    if ($itemTo) {
                        DB::table('inventory_items')
                            ->where('inventory_item_id', $item['inventory_item_id'])
                            ->where('outlet_id', $toOutlet)
                            ->update(['current_stock' => $itemTo->current_stock + $item['quantity']]);
                    } else {
                        DB::table('inventory_items')->insert([
                            'outlet_id' => $toOutlet,
                            'inventory_item_id' => $item['inventory_item_id'],
                            'name' => $itemFrom->name,
                            'current_stock' => $item['quantity'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    
                    DB::table('stock_transfers')->insert([
                        'from_outlet_id' => $fromOutlet,
                        'to_outlet_id' => $toOutlet,
                        'item_id' => $item['inventory_item_id'],
                        'quantity' => $item['quantity'],
                        'status' => 'completed',
                        'user_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function settings($id)
    {
        $outlet = DB::table('outlets')->find($id);
        $tenantId = $outlet->tenant_id ?? 1;
        $taxes = DB::table('taxes')->where('tenant_id', $tenantId)->get();
        
        return view('admin.outlets.settings', compact('outlet', 'taxes'));
    }

    public function updateSettings(Request $request, $id)
    {
        DB::table('outlets')->where('id', $id)->update([
            'currency' => $request->currency,
            'timezone' => $request->timezone,
            'date_format' => $request->date_format,
            'time_format' => $request->time_format,
            'invoice_prefix' => $request->invoice_prefix,
            'invoice_footer' => $request->invoice_footer,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function saveTax(Request $request, $id)
    {
        DB::table('taxes')->insert([
            'outlet_id' => $id,
            'name' => $request->name,
            'rate' => $request->rate,
            'type' => $request->type,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deleteTax($id)
    {
        DB::table('taxes')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function comparison()
    {
        $tenantId = Auth::user()->tenant_id ?? session('tenant_id') ?? 1;
        
        $outlets = DB::table('outlets')->where('tenant_id', $tenantId)->where('is_active', 1)->get();
        
        foreach ($outlets as $outlet) {
            $outlet->today_sales = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereDate('order_date', today())
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            $outlet->today_orders = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereDate('order_date', today())
                ->where('status', '!=', 'cancelled')
                ->count();
            $outlet->month_sales = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereMonth('order_date', now()->month)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            $outlet->month_orders = DB::table('orders')
                ->where('outlet_id', $outlet->id)
                ->whereMonth('order_date', now()->month)
                ->where('status', '!=', 'cancelled')
                ->count();
        }
        
        return view('admin.outlets.comparison', compact('outlets'));
    }
}