<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function sales(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $query = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled');
        
        $orders = $query->orderBy('order_date', 'desc')->get();
        
        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        $totalTax = $orders->sum('tax_amount');
        $totalDiscount = $orders->sum('discount_amount');
        $totalRefunds = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->where('status', 'refunded')
            ->sum('total');
        
        $byPaymentMethod = DB::table('payments')
            ->where('outlet_id', $outletId)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();
        
        $byOrderType = $query->select('order_type', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('order_type')
            ->get();
        
        return view('admin.reports.sales', compact('orders', 'totalSales', 'totalOrders', 'avgOrderValue', 'totalTax', 'totalDiscount', 'totalRefunds', 'startDate', 'endDate', 'byPaymentMethod', 'byOrderType'));
    }

    public function dailySummary(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $date = $request->date ?? Carbon::today()->format('Y-m-d');
        
        $orders = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereDate('order_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get();
        
        $hourlySales = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereDate('order_date', $date)
            ->where('status', '!=', 'cancelled')
            ->select(DB::raw('HOUR(order_date) as hour'), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as sales'))
            ->groupBy('hour')
            ->get();
        
        $topItems = DB::table('order_items')
            ->whereDate('created_at', $date)
            ->select('item_name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(total_price) as total'))
            ->groupBy('item_name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
        
        $stats = [
            'total_orders' => $orders->count(),
            'total_sales' => $orders->sum('total'),
            'avg_order_value' => $orders->count() > 0 ? $orders->sum('total') / $orders->count() : 0,
            'dine_in' => $orders->where('order_type', 'dine-in')->sum('total'),
            'takeaway' => $orders->where('order_type', 'takeaway')->sum('total'),
            'delivery' => $orders->where('order_type', 'delivery')->sum('total'),
        ];
        
        return view('admin.reports.daily-summary', compact('stats', 'hourlySales', 'topItems', 'date'));
    }

    public function itemPerformance(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $items = DB::table('order_items')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.outlet_id', $outletId)
            ->whereBetween('order_items.created_at', [$startDate, $endDate])
            ->select('order_items.item_name', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.total_price) as total'), DB::raw('COUNT(DISTINCT order_id) as order_count'))
            ->groupBy('order_items.item_name')
            ->orderByDesc('total')
            ->limit(20)
            ->get();
        
        return view('admin.reports.item-performance', compact('items', 'startDate', 'endDate'));
    }

    public function inventory(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $consumption = DB::table('stock_transactions')
            ->where('outlet_id', $outletId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('transaction_type', 'out')
            ->select('item_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_value'))
            ->groupBy('item_id')
            ->orderByDesc('total_value')
            ->get();
        
        $currentStock = DB::table('inventory_items')
            ->where('outlet_id', $outletId)
            ->orderBy('current_stock', 'asc')
            ->get();
        
        return view('admin.reports.inventory', compact('consumption', 'currentStock', 'startDate', 'endDate'));
    }

    public function profitLoss(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $revenue = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        
        $costOfGoods = DB::table('stock_transactions')
            ->where('outlet_id', $outletId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('transaction_type', 'out')
            ->sum('total_price');
        
        $expenses = DB::table('expenses')
            ->where('outlet_id', $outletId)
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');
        
        $grossProfit = $revenue - $costOfGoods;
        $netProfit = $grossProfit - $expenses;
        $margin = $revenue > 0 ? ($netProfit / $revenue) * 100 : 0;
        
        return view('admin.reports.profit-loss', compact('revenue', 'costOfGoods', 'expenses', 'grossProfit', 'netProfit', 'margin', 'startDate', 'endDate'));
    }

    public function staffPerformance(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $staff = DB::table('users')
            ->where('outlet_id', $outletId)
            ->where('is_active', 1)
            ->get();
        
        foreach ($staff as $s) {
            $s->order_count = DB::table('orders')
                ->where('user_id', $s->id)
                ->whereBetween('order_date', [$startDate, $endDate])
                ->count();
            $s->total_sales = DB::table('orders')
                ->where('user_id', $s->id)
                ->whereBetween('order_date', [$startDate, $endDate])
                ->where('status', '!=', 'cancelled')
                ->sum('total');
        }
        
        return view('admin.reports.staff-performance', compact('staff', 'startDate', 'endDate'));
    }

    public function outletComparison()
    {
        $outlets = DB::table('outlets')->where('is_active', 1)->get();
        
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
                ->whereMonth('order_date', Carbon::now()->month)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
        }
        
        return view('admin.reports.outlet-comparison', compact('outlets'));
    }

    public function taxReport(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $startDate = $request->start_date ?? Carbon::today()->subDays(30)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $taxCollections = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->select(DB::raw('SUM(tax_amount) as total_tax'), DB::raw('SUM(subtotal) as total_sales'))
            ->first();
        
        return view('admin.reports.tax-report', compact('taxCollections', 'startDate', 'endDate'));
    }

    public function exportSales(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $orders = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [$request->start_date, $request->end_date])
            ->where('status', '!=', 'cancelled')
            ->orderBy('order_date', 'desc')
            ->get();
        
        $csv = "Order Number,Date,Type,Subtotal,Tax,Discount,Total,Status\n";
        foreach ($orders as $o) {
            $csv .= "{$o->order_number},{$o->order_date},{$o->order_type},{$o->subtotal},{$o->tax_amount},{$o->discount_amount},{$o->total},{$o->status}\n";
        }
        
        return response($csv)->header('Content-Type', 'text/csv')->header('Content-Disposition', 'attachment; filename=sales-report.csv');
    }

    public function dashboard()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $todayOrders = DB::table('orders')->where('outlet_id', $outletId)->whereDate('order_date', today())->count();
        $todaySales = DB::table('orders')->where('outlet_id', $outletId)->whereDate('order_date', today())->where('status', '!=', 'cancelled')->sum('total');
        
        $monthOrders = DB::table('orders')->where('outlet_id', $outletId)->whereMonth('order_date', Carbon::now()->month)->count();
        $monthSales = DB::table('orders')->where('outlet_id', $outletId)->whereMonth('order_date', Carbon::now()->month)->where('status', '!=', 'cancelled')->sum('total');
        
        $todayByType = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereDate('order_date', today())
            ->select('order_type', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('order_type')
            ->get();
        
        $last7Days = DB::table('orders')
            ->where('outlet_id', $outletId)
            ->whereBetween('order_date', [Carbon::today()->subDays(7), Carbon::today()])
            ->select(DB::raw('DATE(order_date) as date'), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as sales'))
            ->groupBy('date')
            ->get();
        
        $topItems = DB::table('order_items')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.outlet_id', $outletId)
            ->whereDate('order_items.created_at', today())
            ->select('item_name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(total_price) as total'))
            ->groupBy('item_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        
        return view('admin.reports.dashboard', compact('todayOrders', 'todaySales', 'monthOrders', 'monthSales', 'todayByType', 'last7Days', 'topItems'));
    }
}