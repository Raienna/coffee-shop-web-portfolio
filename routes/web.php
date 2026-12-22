<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
// ============ user public ============
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\Checkout\CartController;

// ============ admin ============
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TablesController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\FootersController;
use App\Http\Controllers\FaQController;
// ============ kitchen ===========
use App\Http\Controllers\Kitchen\OrderController as KitchenOrderController;



Route::get('welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/', function () {
    Log::info("Get /");
    $startTime = microtime(true);
    // Simple cache-aside logic
    if (Cache::has('tasks')) {
        $data = Cache::get('tasks');
    } else {
        $data = Task::orderBy('created_at', 'asc')->get();
        Cache::add('tasks', $data);
    }
    return view('tasks', ['tasks' => $data, 'elapsed' => microtime(true) - $startTime]);
});

Route::get('/landing', function () {
    return view('landing');
})->name('landing');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ========== ADMIN ==========
Route::middleware(['auth', 'role:super admin|admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class)
        ->middleware('permission:products.view|products.create|products.edit|products.delete');

    Route::resource('tables', TablesController::class);
    Route::get('tables/{table}/orders', [TablesController::class, 'orders'])
        ->name('tables.orders')
        ->middleware('permission:tables.view-orders');
    Route::post('tables/{table}/assign-order', [TablesController::class, 'assignOrder'])
        ->name('tables.assign-order')
        ->middleware('permission:tables.assign-order');
    Route::post('tables/{table}/unassign-order', [TablesController::class, 'unassignOrder'])
        ->name('tables.unassign-order')
        ->middleware('permission:tables.unassign-order');

    Route::get('orders', [AdminOrderController::class, 'index'])
        ->name('orders.index')
        ->middleware('permission:orders.view');
    Route::patch('orders/{order}', [AdminOrderController::class, 'update'])
        ->name('orders.update')
        ->middleware('permission:orders.update');

    Route::get('reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('permission:reports.view');

    Route::resource('footers', FootersController::class);
    Route::resource('faqs', FaQController::class);
});
// ========== ROLE & PERMISSION ==========
Route::middleware(['auth', 'role:super admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserRoleController::class);
    Route::patch('users/{user}/toggle-status', [UserRoleController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::get('users/{user}/permissions', [UserRoleController::class, 'editPermissions'])->name('users.editPermissions');
    Route::put('users/{user}/permissions', [UserRoleController::class, 'updatePermissions'])->name('users.updatePermissions');
});    
// ========== KITCHEN / BAR ==========
Route::middleware(['auth', 'role:kitchen|bar|super admin'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/orders', [KitchenOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/serve', [KitchenOrderController::class, 'serve'])
        ->name('orders.serve')
        ->middleware('permission:kitchen.serve');

    Route::get('/bar', [KitchenOrderController::class, 'bar'])->name('bar.index');
    Route::post('/bar/{order}/serve', [KitchenOrderController::class, 'serveBar'])
        ->name('bar.serve')
        ->middleware('permission:bar.serve');
});

// ========== PUBLIC ==========
Route::name('user.')->group(function () {
    Route::get('/products', [UserProductController::class, 'index'])->name('products.index');

    Route::get('/products/s/{search}', [UserProductController::class, 'index'])
        ->where('search', '[^/]+')
        ->name('products.search');

    Route::get('/products/c/{category}', [UserProductController::class, 'index'])
        ->whereUuid('category')
        ->name('products.category');

    Route::get('/products/c/{category}/s/{search}', [UserProductController::class, 'index'])
        ->whereUuid('category')
        ->where('search', '[^/]+')
        ->name('products.category_search');
});

// keranjang
Route::view('/keranjang', 'keranjang')->middleware('verify.table')->name('keranjang');

Route::prefix('cart')
    ->middleware('verify.table')
    ->controller(CartController::class)
    ->group(function () {
        Route::post('add', 'addToCart');
        Route::post('update-qty', 'updateItemQty');
        Route::delete('/item', 'removeItem');
        Route::post('update-customer', 'updateCustomer');
        Route::get('/', 'getCart');
        Route::post('checkout', 'checkout');
        Route::get('count', 'getCartCount');
});

Route::get('/t/{tableCode}', function ($tableCode) {
    // di sini nggak perlu set session lagi,
    // karena middleware sudah ngurusin validasi + set session
    Log::info("QR accessed by IP: " . request()->ip() . " for table: " . $tableCode);

    return redirect()->route('user.products.index');
})
->middleware('verify.table')
->where('tableCode', 'TBL[A-Z0-9]{6}')
->name('table.access');

// public faqs
Route::get('/faq-questions', [FaQController::class, 'PublicFAQs'])->name('faqs.public');

// guest reservation
Route::view('/reservasi', 'guest.reservation')->name('guest.reservation');

// debugging
Route::get('/kitchen/debug', [\App\Http\Controllers\Kitchen\OrderController::class, 'debugAll']);
require __DIR__.'/auth.php';
