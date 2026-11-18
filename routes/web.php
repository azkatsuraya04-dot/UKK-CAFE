<?php

use App\Http\Controllers\CustomerPasswordResetController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SupplierSyncController;
use App\Http\Controllers\MarginReportController;
use App\Http\Controllers\LowStockReportController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeDataImportController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StockEntryController;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\StockEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    // Ganti password Manajer dan Kasir
    Route::get('/password/edit', [PasswordController::class, 'edit'])
    ->name('password.edit');

    Route::put('/password', [PasswordController::class, 'update'])
    ->name('password.update');

    // Dashboard sesuai peran pengguna
    Route::get('/dashboard', function (Request $request) {

        $role = $request->user()->role;

        // Dashboard Manajer
        if ($role === 'manajer') {

            $totalMenus = Menu::count();

            $totalIngredients = Ingredient::count();

            $menusWithRecipes = Menu::whereHas('recipe.recipeDetails')
                ->count();

            $lowStockIngredients = Ingredient::whereColumn(
                'current_stock',
                '<=',
                'minimum_stock'
            )->count();

            $todayStockEntries = StockEntry::whereDate(
                'entry_date',
                today()
            )->count();

            $latestStockEntries = StockEntry::with('ingredient')
                ->orderByDesc('entry_date')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            return view('dashboard-manager', compact(
                'totalMenus',
                'totalIngredients',
                'menusWithRecipes',
                'lowStockIngredients',
                'todayStockEntries',
                'latestStockEntries'
            ));
        }

        // Dashboard Kasir
        if ($role === 'kasir') {

            $todayOrders = Order::whereDate('order_date', today())
                ->where('status', '!=', 'dibatalkan')
                ->count();

            $waitingOrders = Order::whereIn('status', [
                'baru',
                'diproses',
            ])->count();

            $completedOrdersToday = Order::whereDate('order_date', today())
                ->where('status', 'selesai')
                ->count();

            $todaySales = Order::whereDate('order_date', today())
                ->where('status', '!=', 'dibatalkan')
                ->sum('total');

            return view('dashboard', compact(
                'todayOrders',
                'waitingOrders',
                'completedOrdersToday',
                'todaySales'
            ));
        }

        abort(403);
    })->name('dashboard');
});

// Seluruh fitur Manajer
Route::middleware(['auth', 'role:manajer'])->group(function () {

    Route::resource('ingredients', IngredientController::class)
        ->except(['show']);

    Route::resource('menus', MenuController::class)
        ->except(['show']);

    // Pengelolaan resep
    Route::get('/recipes', [RecipeController::class, 'index'])
        ->name('recipes.index');

    Route::get('/recipes/{menu}/edit', [RecipeController::class, 'edit'])
        ->name('recipes.edit');

    Route::put('/recipes/{menu}', [RecipeController::class, 'update'])
        ->name('recipes.update');

    // Stok masuk
    Route::get('/stock-entries', [StockEntryController::class, 'index'])
        ->name('stock-entries.index');

    Route::get('/stock-entries/create', [StockEntryController::class, 'create'])
        ->name('stock-entries.create');

    Route::post('/stock-entries', [StockEntryController::class, 'store'])
        ->name('stock-entries.store');

    // Impor data CSV
    Route::get('/data-import', [CafeDataImportController::class, 'index'])
        ->name('data-import.index');

    Route::post('/data-import', [CafeDataImportController::class, 'store'])
        ->name('data-import.store');

    Route::get('/data-import/laporan/{filename}', [
        CafeDataImportController::class,
        'downloadReport',
    ])->name('data-import.report');

    // Laporan penjualan per menu
    Route::get('/reports/sales', [SalesReportController::class, 'index'])
    ->name('reports.sales.index');

    // Laporan bahan menipis
    Route::get('/reports/low-stock', [LowStockReportController::class, 'index'])
    ->name('reports.low-stock.index');

    // Laporan margin per menu
    Route::get('/reports/margin', [MarginReportController::class, 'index'])
    ->name('reports.margin.index');

    // Sinkronisasi harga dari Supplier
    Route::post('/ingredients/sync-prices', [
    SupplierSyncController::class,
    'store',
    ])->name('ingredients.sync-prices');
});

// Seluruh fitur Kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.status');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel');

    // Reset password Pelanggan
    Route::get('/customers/reset-password', [
        CustomerPasswordResetController::class,
        'index',
    ])->name('customers.password-reset.index');

    Route::post('/customers/{customer}/reset-password', [
        CustomerPasswordResetController::class,
        'store',
    ])->name('customers.password-reset.store');
});
