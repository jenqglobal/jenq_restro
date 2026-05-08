<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $query = DB::table('customers')->where('outlet_id', $outletId);
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->loyalty_level) {
            $query->where('loyalty_level', $request->loyalty_level);
        }
        
        $customers = $query->orderBy('name')->paginate(20);
        
        $stats = [
            'total' => DB::table('customers')->where('outlet_id', $outletId)->count(),
            'new_today' => DB::table('customers')->where('outlet_id', $outletId)->whereDate('created_at', today())->count(),
            'total_loyalty_points' => DB::table('customers')->where('outlet_id', $outletId)->sum('loyalty_points'),
            'total_wallet_balance' => DB::table('customers')->where('outlet_id', $outletId)->sum('wallet_balance'),
        ];
        
        return view('admin.customers.index', compact('customers', 'stats'));
    }

    public function lookup(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $customer = DB::table('customers')
            ->where('outlet_id', $outletId)
            ->where('phone', 'like', '%' . $request->phone . '%')
            ->first();
        
        return response()->json([
            'customer' => $customer ? [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'address' => $customer->address,
                'loyalty_points' => $customer->loyalty_points ?? 0,
                'wallet_balance' => $customer->wallet_balance ?? 0,
            ] : null
        ]);
    }

    public function create()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $existing = DB::table('customers')->where('phone', $request->phone)->where('outlet_id', $outletId)->first();
        if ($existing) {
            return response()->json(['error' => 'Customer with this phone already exists'], 400);
        }
        
        DB::table('customers')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'date_of_birth' => $request->date_of_birth,
            'anniversary' => $request->anniversary,
            'loyalty_points' => 100,
            'loyalty_level' => 'Bronze',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function show($id)
    {
        $customer = DB::table('customers')->find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }
        
        $orders = DB::table('orders')
            ->where('customer_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $orderCount = DB::table('orders')->where('customer_id', $id)->count();
        $totalSpent = DB::table('orders')->where('customer_id', $id)->sum('total');
        $avgOrderValue = $orderCount > 0 ? $totalSpent / $orderCount : 0;
        
        return response()->json(compact('customer', 'orders', 'orderCount', 'totalSpent', 'avgOrderValue'));
    }

    public function update(Request $request, $id)
    {
        DB::table('customers')->where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'date_of_birth' => $request->date_of_birth,
            'anniversary' => $request->anniversary,
            'notes' => $request->notes,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        DB::table('customers')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function getOrderHistory($id)
    {
        $orders = DB::table('orders')
            ->where('customer_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.customers.order-history', compact('orders'));
    }

    public function addPoints(Request $request, $id)
    {
        $customer = DB::table('customers')->find($id);
        
        $newPoints = $customer->loyalty_points + $request->points;
        
        $level = 'Bronze';
        if ($newPoints >= 5000) $level = 'Platinum';
        elseif ($newPoints >= 2000) $level = 'Gold';
        elseif ($newPoints >= 500) $level = 'Silver';
        
        DB::table('customers')->where('id', $id)->update([
            'loyalty_points' => $newPoints,
            'loyalty_level' => $level,
            'updated_at' => now(),
        ]);
        
        DB::table('loyalty_transactions')->insert([
            'customer_id' => $id,
            'points' => $request->points,
            'type' => 'earned',
            'reference' => $request->reference,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'new_points' => $newPoints, 'level' => $level]);
    }

    public function redeemPoints(Request $request, $id)
    {
        $customer = DB::table('customers')->find($id);
        
        if ($customer->loyalty_points < $request->points) {
            return response()->json(['error' => 'Insufficient points'], 400);
        }
        
        $newPoints = $customer->loyalty_points - $request->points;
        
        $level = 'Bronze';
        if ($newPoints >= 5000) $level = 'Platinum';
        elseif ($newPoints >= 2000) $level = 'Gold';
        elseif ($newPoints >= 500) $level = 'Silver';
        
        DB::table('customers')->where('id', $id)->update([
            'loyalty_points' => $newPoints,
            'loyalty_level' => $level,
            'updated_at' => now(),
        ]);
        
        DB::table('loyalty_transactions')->insert([
            'customer_id' => $id,
            'points' => $request->points,
            'type' => 'redeemed',
            'reference' => $request->reference,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'new_points' => $newPoints, 'level' => $level]);
    }

    public function addWalletBalance(Request $request, $id)
    {
        $customer = DB::table('customers')->find($id);
        
        DB::table('customers')->where('id', $id)->update([
            'wallet_balance' => $customer->wallet_balance + $request->amount,
            'updated_at' => now(),
        ]);
        
        DB::table('wallet_transactions')->insert([
            'customer_id' => $id,
            'amount' => $request->amount,
            'type' => 'credit',
            'reference' => $request->reference,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deductWalletBalance(Request $request, $id)
    {
        $customer = DB::table('customers')->find($id);
        
        if ($customer->wallet_balance < $request->amount) {
            return response()->json(['error' => 'Insufficient wallet balance'], 400);
        }
        
        DB::table('customers')->where('id', $id)->update([
            'wallet_balance' => $customer->wallet_balance - $request->amount,
            'updated_at' => now(),
        ]);
        
        DB::table('wallet_transactions')->insert([
            'customer_id' => $id,
            'amount' => $request->amount,
            'type' => 'debit',
            'reference' => $request->reference,
            'user_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function getLoyaltyTransactions($id)
    {
        $transactions = DB::table('loyalty_transactions')
            ->where('customer_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
        
        return response()->json($transactions);
    }

    public function getWalletTransactions($id)
    {
        $transactions = DB::table('wallet_transactions')
            ->where('customer_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
        
        return response()->json($transactions);
    }

    public function createCoupon(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        DB::table('coupons')->insert([
            'outlet_id' => $outletId,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'max_discount' => $request->max_discount,
            'min_order_value' => $request->min_order_value,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'usage_limit' => $request->usage_limit,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function coupons()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        $coupons = DB::table('coupons')->where('outlet_id', $outletId)->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.customers.coupons', compact('coupons'));
    }

    public function updateCoupon(Request $request, $id)
    {
        DB::table('coupons')->where('id', $id)->update([
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'max_discount' => $request->max_discount,
            'min_order_value' => $request->min_order_value,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'usage_limit' => $request->usage_limit,
            'is_active' => $request->is_active,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deleteCoupon($id)
    {
        DB::table('coupons')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function feedback(Request $request)
    {
        DB::table('feedback')->insert([
            'order_id' => $request->order_id,
            'customer_id' => $request->customer_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function allFeedback()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $feedback = DB::table('feedback')
            ->leftJoin('orders', 'feedback.order_id', '=', 'orders.id')
            ->leftJoin('customers', 'feedback.customer_id', '=', 'customers.id')
            ->where('orders.outlet_id', $outletId)
            ->select('feedback.*', 'orders.order_number', 'customers.name as customer_name')
            ->orderBy('feedback.created_at', 'desc')
            ->paginate(20);
        
        $avgRating = DB::table('feedback')->avg('rating') ?? 0;
        
        return view('admin.customers.feedback', compact('feedback', 'avgRating'));
    }

    public function search(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $customers = DB::table('customers')
            ->where('outlet_id', $outletId)
            ->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('phone', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%');
            })
            ->limit(10)
            ->get();
        
        return response()->json($customers);
    }

    public function bulkSMS(Request $request)
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $customerIds = $request->customer_ids;
        
        foreach ($customerIds as $customerId) {
            DB::table('sms_queue')->insert([
                'customer_id' => $customerId,
                'message' => $request->message,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        return response()->json(['success' => true, 'queued' => count($customerIds)]);
    }

    public function topCustomers()
    {
        $outletId = Auth::user()->outlet_id ?? session('current_outlet_id') ?? 1;
        
        $top = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->where('orders.outlet_id', $outletId)
            ->select('customers.id', 'customers.name', 'customers.phone', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(orders.total) as total_spent'))
            ->groupBy('customers.id')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();
        
        return view('admin.customers.top', compact('top'));
    }
}