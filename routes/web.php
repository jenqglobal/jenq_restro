<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\KdsController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\DemoDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/demo-seed', [DemoDataController::class, 'seed']);
Route::get('/demo-clear', [DemoDataController::class, 'clear']);

Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/switch-outlet', [DashboardController::class, 'switchOutlet'])->name('switch-outlet');

        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/menu-items', [PosController::class, 'getMenuItems'])->name('pos.menu-items');
        Route::post('/pos/create-order', [PosController::class, 'createOrder'])->name('pos.create-order');
        Route::get('/pos/order/{id}', [PosController::class, 'getOrder'])->name('pos.get-order');
        Route::post('/pos/add-item', [PosController::class, 'addItemToOrder'])->name('pos.add-item');
        Route::post('/pos/payment', [PosController::class, 'processPayment'])->name('pos.payment');
        Route::post('/pos/coupon', [PosController::class, 'applyCoupon'])->name('pos.coupon');
        Route::post('/pos/cancel-order/{id}', [PosController::class, 'cancelOrder'])->name('pos.cancel-order');
        Route::post('/pos/split-bill', [PosController::class, 'splitBill'])->name('pos.split-bill');
        Route::get('/pos/order-details/{id}', [PosController::class, 'orderDetails'])->name('pos.order-details');

        Route::get('/kds', [KdsController::class, 'index'])->name('kds.index');
        Route::get('/kds/api/orders', [KdsController::class, 'getOrdersApi'])->name('kds.api.orders');
        Route::post('/kds/start/{id}', [KdsController::class, 'startPreparing'])->name('kds.start');
        Route::post('/kds/ready/{id}', [KdsController::class, 'markReady'])->name('kds.ready');
        Route::post('/kds/served/{id}', [KdsController::class, 'markServed'])->name('kds.served');
        Route::post('/kds/dispatch/{id}', [KdsController::class, 'dispatchOrder'])->name('kds.dispatch');
        Route::post('/kds/item-status', [KdsController::class, 'updateItemStatus'])->name('kds.item-status');
        Route::get('/kds/orders', [KdsController::class, 'getOrders'])->name('kds.orders');
        Route::post('/kds/acknowledge/{id}', [KdsController::class, 'acknowledgeOrder'])->name('kds.acknowledge');

        Route::get('/tables', [TableController::class, 'index'])->name('tables.index');
        Route::post('/tables', [TableController::class, 'store'])->name('tables.store');
        Route::put('/tables/{id}', [TableController::class, 'update'])->name('tables.update');
        Route::post('/tables/update-layout', [TableController::class, 'updateLayout'])->name('tables.layout');
        Route::post('/tables/{id}/waiter', [TableController::class, 'assignWaiter'])->name('tables.waiter');
        Route::post('/tables/{id}/status', [TableController::class, 'updateStatus'])->name('tables.status');
        Route::get('/tables/{id}/order', [TableController::class, 'getActiveOrder'])->name('tables.order');
        Route::post('/tables/reserve/{id}', [TableController::class, 'reserveTable'])->name('tables.reserve');
        Route::post('/tables/release/{id}', [TableController::class, 'releaseTable'])->name('tables.release');

        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/categories/{id}/items', [MenuController::class, 'items'])->name('menu.category.items');
        Route::get('/menu/items/{id}', [MenuController::class, 'showItem'])->name('menu.items.show');
        Route::get('/menu/item/show/{id}', [MenuController::class, 'showItem'])->name('menu.item.show');
        Route::post('/menu/item/toggle/{id}', [MenuController::class, 'toggleAvailability'])->name('menu.item.toggle');
        Route::get('/menu/item/delete/{id}', [MenuController::class, 'deleteItem'])->name('menu.item.delete');
        Route::get('/menu/item/duplicate/{id}', [MenuController::class, 'duplicateItem'])->name('menu.item.duplicate');
        Route::get('/menu/categories/create', [MenuController::class, 'createCategory'])->name('menu.create-category');
        Route::post('/menu/categories', [MenuController::class, 'storeCategory'])->name('menu.store-category');
        Route::get('/menu/categories/{id}/edit', [MenuController::class, 'editCategory'])->name('menu.edit-category');
        Route::put('/menu/categories/{id}', [MenuController::class, 'updateCategory'])->name('menu.update-category');
        Route::delete('/menu/categories/{id}', [MenuController::class, 'deleteCategory'])->name('menu.delete-category');
        Route::get('/menu/categories/{id}/items', [MenuController::class, 'items'])->name('menu.category.items');
        Route::get('/menu/items/create', [MenuController::class, 'createItem'])->name('menu.create-item');
        Route::post('/menu/items', [MenuController::class, 'storeItem'])->name('menu.store-item');
        Route::get('/menu/items/{id}/edit', [MenuController::class, 'editItem'])->name('menu.edit-item');
        Route::put('/menu/items/{id}', [MenuController::class, 'updateItem'])->name('menu.update-item');
        Route::post('/menu/items/{id}/toggle', [MenuController::class, 'toggleAvailability'])->name('menu.toggle');
        Route::delete('/menu/items/{id}', [MenuController::class, 'deleteItem'])->name('menu.delete-item');
        Route::post('/menu/item/store', [MenuController::class, 'storeItem'])->name('menu.item.store');
        Route::post('/menu/item/update/{id}', [MenuController::class, 'updateItem'])->name('menu.item.update');
        Route::post('/menu/category/store', [MenuController::class, 'storeCategory'])->name('menu.category.store');
        Route::post('/menu/recipe', [MenuController::class, 'saveRecipe'])->name('menu.recipe');

        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
        Route::post('/inventory/stock-in', [InventoryController::class, 'stockIn'])->name('inventory.stock-in');
        Route::post('/inventory/stock-out', [InventoryController::class, 'stockOut'])->name('inventory.stock-out');
        Route::post('/inventory/adjustment', [InventoryController::class, 'adjustments'])->name('inventory.adjustment');
        Route::get('/inventory/{item_id}/transactions', [InventoryController::class, 'transactions'])->name('inventory.transactions');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/lookup', [CustomerController::class, 'lookup'])->name('customers.lookup');
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
        Route::get('/customers/{id}/orders', [CustomerController::class, 'orderHistory'])->name('customers.orders');
        Route::post('/customers/{id}/points', [CustomerController::class, 'addPoints'])->name('customers.add-points');
        Route::post('/customers/{id}/redeem', [CustomerController::class, 'redeemPoints'])->name('customers.redeem-points');
        Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        Route::get('/reports/sales', [ReportsController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/items', [ReportsController::class, 'itemPerformance'])->name('reports.items');
        Route::get('/reports/inventory', [ReportsController::class, 'inventory'])->name('reports.inventory');
        Route::get('/reports/profit-loss', [ReportsController::class, 'profitLoss'])->name('reports.profit-loss');
        Route::get('/reports/staff', [ReportsController::class, 'staffPerformance'])->name('reports.staff');
        Route::get('/reports/daily', [ReportsController::class, 'dailySummary'])->name('reports.daily');

        Route::get('/outlets', [OutletController::class, 'index'])->name('outlets.index');
        Route::get('/outlets/create', [OutletController::class, 'create'])->name('outlets.create');
        Route::post('/outlets', [OutletController::class, 'store'])->name('outlets.store');
        Route::get('/outlets/{id}', [OutletController::class, 'show'])->name('outlets.show');
        Route::get('/outlets/{id}/edit', [OutletController::class, 'edit'])->name('outlets.edit');
        Route::put('/outlets/{id}', [OutletController::class, 'update'])->name('outlets.update');
        Route::get('/outlets/{id}/settings', [OutletController::class, 'settings'])->name('outlets.settings');
        Route::put('/outlets/{id}/settings', [OutletController::class, 'updateSettings'])->name('outlets.update-settings');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/tax', [SettingsController::class, 'tax'])->name('settings.tax');
        Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    });
});

Route::get('/home', [DashboardController::class, 'index'])->name('home');