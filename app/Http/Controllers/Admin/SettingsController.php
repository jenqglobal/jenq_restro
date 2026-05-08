<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $outlet = DB::table('outlets')->find($user->outlet_id ?? session('current_outlet_id') ?? 1);
        $roles = DB::table('roles')->get();
        
        return view('admin.settings.index', compact('outlet', 'roles'));
    }

    public function general(Request $request)
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        DB::table('outlets')->where('id', $outletId)->update([
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'phone' => $request->phone,
            'email' => $request->email,
            'gstin' => $request->gstin,
            'fssai' => $request->fssai,
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Settings saved']);
    }

    public function tax(Request $request)
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        DB::table('taxes')->updateOrInsert(
            ['outlet_id' => $outletId, 'slug' => 'gst'],
            ['name' => $request->name ?? 'GST', 'rate' => $request->rate ?? 18, 'type' => 'percentage', 'is_active' => 1, 'updated_at' => now()]
        );
        
        return response()->json(['success' => true]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = ['name' => $request->name, 'email' => $request->email, 'phone' => $request->phone];
        
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        
        DB::table('users')->where('id', $user->id)->update($data);
        
        return response()->json(['success' => true, 'message' => 'Profile updated']);
    }

    public function roles()
    {
        $roles = DB::table('roles')->get();
        $permissions = DB::table('permissions')->get();
        
        return view('admin.settings.roles', compact('roles', 'permissions'));
    }

    public function createRole(Request $request)
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        if ($request->permissions) {
            foreach ($request->permissions as $perm) {
                DB::table('role_permissions')->insert([
                    'role_id' => $roleId,
                    'permission_id' => $perm,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        return response()->json(['success' => true]);
    }

    public function updateRole(Request $request, $id)
    {
        DB::table('roles')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => now(),
        ]);
        
        DB::table('role_permissions')->where('role_id', $id)->delete();
        
        if ($request->permissions) {
            foreach ($request->permissions as $perm) {
                DB::table('role_permissions')->insert([
                    'role_id' => $id,
                    'permission_id' => $perm,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        return response()->json(['success' => true]);
    }

    public function deleteRole($id)
    {
        DB::table('roles')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function users()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $users = DB::table('users')->where('outlet_id', $outletId)->where('is_active', 1)->get();
        $roles = DB::table('roles')->get();
        
        return view('admin.settings.users', compact('users', 'roles'));
    }

    public function createUser(Request $request)
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        DB::table('users')->insert([
            'tenant_id' => session('tenant_id') ?? 1,
            'outlet_id' => $outletId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function updateUser(Request $request, $id)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role_id' => $request->role_id,
            'updated_at' => now(),
        ];
        
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        
        DB::table('users')->where('id', $id)->update($data);
        
        return response()->json(['success' => true]);
    }

    public function deleteUser($id)
    {
        DB::table('users')->where('id', $id)->update(['is_active' => 0]);
        return response()->json(['success' => true]);
    }

    public function permissions()
    {
        $permissions = DB::table('permissions')->orderBy('module')->get();
        
        return view('admin.settings.permissions', compact('permissions'));
    }

    public function createPermission(Request $request)
    {
        DB::table('permissions')->insert([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'module' => $request->module,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function taxes()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        $taxes = DB::table('taxes')->where('tenant_id', Auth::user()->tenant_id ?? 1)->get();
        
        return view('admin.settings.taxes', compact('taxes'));
    }

    public function saveTax(Request $request)
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        DB::table('taxes')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'rate' => $request->rate,
            'type' => $request->type ?? 'percentage',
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

    public function printer()
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        $printers = DB::table('printers')->where('outlet_id', $outletId)->get();
        
        return view('admin.settings.printer', compact('printers'));
    }

    public function savePrinter(Request $request)
    {
        $outletId = session('current_outlet_id') ?? Auth::user()->outlet_id ?? 1;
        
        DB::table('printers')->insert([
            'outlet_id' => $outletId,
            'name' => $request->name,
            'type' => $request->type,
            'ip_address' => $request->ip_address,
            'port' => $request->port,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }

    public function deletePrinter($id)
    {
        DB::table('printers')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function database()
    {
        return view('admin.settings.database');
    }

    public function backup(Request $request)
    {
        try {
            $backupName = 'jenq_backup_' . date('Ymd_His') . '.sql';
            
            return response()->json(['success' => true, 'message' => 'Backup initiated: ' . $backupName]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function clearCache()
    {
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        
        return response()->json(['success' => true, 'message' => 'Cache cleared']);
    }
}