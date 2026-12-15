<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminAccessController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CapitalEvaluationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShiftController as PosShiftController;
use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerCreditController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // POS - للجميع
    Route::get('/', function () {
    return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'pos.index');
});
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/receipt/{sale}', [PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/pos/search', [PosController::class, 'searchProduct'])->name('pos.search');
    Route::get('/pos/barcode/{barcode}', [PosController::class, 'getProductByBarcode'])->name('pos.barcode');
    Route::post('/pos/complete', [PosController::class, 'completeSale'])->name('pos.complete');
    Route::get('/pos/shift/current', [PosShiftController::class, 'current'])->name('pos.shift.current');
    Route::post('/pos/shift/open', [PosShiftController::class, 'open'])->name('pos.shift.open');
    Route::get('/pos/shift/details', [PosShiftController::class, 'getOpenShiftDetails'])->name('pos.shift.details');
    Route::post('/pos/shift/close', [PosShiftController::class, 'close'])->name('pos.shift.close');

    // Admin فقط
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::post('access', [AdminAccessController::class, 'verify'])
            ->middleware('throttle:5,1')
            ->name('access.verify');
        Route::get('/', [DashboardController::class, 'index'])->middleware('admin.pin')->name('dashboard');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('suppliers', SupplierController::class);
        Route::post('suppliers/{supplier}/payment', [SupplierController::class, 'addPayment'])->name('suppliers.payment');
        Route::post('suppliers/{supplier}/credit', [SupplierController::class, 'addCredit'])->name('suppliers.credit');
        Route::resource('customers', CustomerController::class)->except('show');
        Route::resource('products', ProductController::class);
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('inventory/adjust-single', [InventoryController::class, 'adjustSingle'])->name('inventory.adjust-single');
        Route::post('inventory/adjust-bulk', [InventoryController::class, 'adjustBulk'])->name('inventory.adjust-bulk');
        Route::get('inventory/barcode/{barcode}', [InventoryController::class, 'getProductByBarcode'])->name('inventory.barcode');
        Route::get('returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('returns/create', [ReturnController::class, 'create'])->name('returns.create');
        Route::post('returns', [ReturnController::class, 'store'])->name('returns.store');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('shifts', [ShiftController::class, 'index'])->name('shifts.index');
        Route::get('shifts/{shift}', [ShiftController::class, 'show'])->name('shifts.show');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('credits', [CustomerCreditController::class, 'index'])->name('credits.index');
        Route::get('credits/customers', [CustomerCreditController::class, 'creditCustomers'])->name('credits.customers');
        Route::post('credits', [CustomerCreditController::class, 'store'])->name('credits.store');
        Route::post('credits/pay', [CustomerCreditController::class, 'payCredit'])->name('credits.pay');
        Route::get('credits/{credit}', [CustomerCreditController::class, 'show'])->name('credits.show');
        Route::post('credits/{credit}/settle', [CustomerCreditController::class, 'markAsPaid'])->name('credits.settle');
        Route::get('capital', [CapitalEvaluationController::class, 'index'])->middleware('admin.pin')->name('capital.index');
        Route::post('capital', [CapitalEvaluationController::class, 'store'])->middleware('admin.pin')->name('capital.store');
    });
});
