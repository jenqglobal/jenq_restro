<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $outletId = $user->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $stats = [
            'today_sales' => DB::table('orders')
                ->where('outlet_id', $outletId)
                ->whereDate('order_date', today())
                ->where('status', '!=', 'cancelled')
                ->sum('total'),
            'today_orders' => DB::table('orders')
                ->where('outlet_id', $outletId)
                ->whereDate('order_date', today())
                ->count(),
            'pending_orders' => DB::table('orders')
                ->where('outlet_id', $outletId)
                ->whereIn('status', ['pending', 'confirmed', 'preparing'])
                ->count(),
            'occupied_tables' => DB::table('tables')
                ->where('outlet_id', $outletId)
                ->where('status', 'occupied')
                ->count(),
        ];
        
        $recentOrders = DB::table('orders')
            ->leftJoin('tables', 'orders.table_id', '=', 'tables.id')
            ->where('orders.outlet_id', $outletId)
            ->select('orders.*', 'tables.table_number')
            ->orderBy('orders.created_at', 'desc')
            ->limit(10)
            ->get();
        
        $tables = DB::table('tables')->where('outlet_id', $outletId)->get();
        $categories = DB::table('menu_categories')->where('outlet_id', $outletId)->get();
        $coupons = DB::table('coupons')->where('tenant_id', $user->tenant_id ?? 1)->get();
            
        return view('admin.dashboard', compact('stats', 'recentOrders', 'tables', 'categories', 'coupons'));
    }

    public function switchOutlet(Request $request)
    {
        $outlet = DB::table('outlets')->find($request->outlet_id);
        if ($outlet) {
            session(['current_outlet_id' => $outlet->id]);
        }
        return redirect()->back();
    }
}