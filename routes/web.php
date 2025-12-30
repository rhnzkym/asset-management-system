<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemLoanController;
use App\Http\Controllers\RoomLoanController;
use App\Http\Controllers\ConsumableAssetController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\StockPlanningController;

    Route::get('/', function () {
        return view('index');
    });

    Route::get('/customerservice', function () {
        return view('customer_service');
    });

    // Auth
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
        Route::post('/register', [AuthController::class, 'register']);
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/rooms-borrow', [AssetController::class, 'indexBorrowRoom'])->name('rooms.indexborrow');


    Route::middleware(['auth'])->group(function () {
        Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
        Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');

        Route::get('/item/export-pdf', [ItemController::class, 'exportPdf'])->name('items.export.pdf');
        Route::get('/item/export-excel', [ItemController::class, 'exportExcel'])->name('items.export.excel');
        Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
    });
    
    // Khusus user
    Route::middleware(['auth', 'role:user'])->group(function () {
        Route::get('/assets/{id}/pinjam', [AssetController::class, 'showPinjamForm'])->name('assets.form_pinjam.form');
        Route::post('/assets/{id}/pinjam', [AssetController::class, 'pinjam'])->name('assets.form_pinjam');
        Route::post('/assets/borrow/{id}/return', [AssetController::class, 'requestReturn'])->name('assets.borrow.return');
        Route::post('/assets/borrow/{id}/confirm', [AssetController::class, 'confirmReturn'])->name('assets.borrow.confirm');
        Route::get('/assets/borrow', [AssetController::class, 'myBorrows'])->middleware('auth')->name('assets.borrow.index');
        Route::get('/assets/borrow/{id}', [AssetController::class, 'showBorrow'])->middleware('auth')->name('assets.borrow.show');
        Route::get('/rooms/borrow', [AssetController::class, 'myBorrowsRoom'])->middleware('auth')->name('rooms.borrow.index');
        Route::get('/rooms/borrow/{id}', [AssetController::class, 'showBorrowRoom'])->middleware('auth')->name('rooms.borrow.show');

        Route::get('/rooms/{id}/pinjam', [AssetController::class, 'showPinjamFormRoom'])->name('rooms.form_pinjam.form');
        Route::post('/rooms/{id}/pinjam', [AssetController::class, 'pinjamRoom'])->name('rooms.form_pinjam');
    });

    // Routes for admin/receptionist
    Route::middleware(['auth', 'role:super_admin,resepsionis'])->group(function () {
        Route::post('/assets/loan/{id}/approve', [AssetController::class, 'approveLoan'])->name('assets.loan.approve');
        Route::post('/assets/loan/{id}/reject', [AssetController::class, 'rejectLoan'])->name('assets.loan.reject');
    });

    Route::middleware(['auth', 'role:super_admin'])->group(function () {
        // User management
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
        Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::post('/user', [UserController::class, 'store'])->name('user.store');
        Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
        
        // Pending user approval
        Route::get('/user/pending', [UserController::class, 'pendingUsers'])->name('user.pending');
        Route::post('/user/{id}/approve', [UserController::class, 'approveUser'])->name('user.approve');
        Route::post('/user/{id}/reject', [UserController::class, 'rejectUser'])->name('user.reject');
        
        // Receptionist management
        Route::get('/receptionist/create', [UserController::class, 'createReceptionist'])->name('receptionist.create');
        Route::post('/receptionist', [UserController::class, 'storeReceptionist'])->name('user.storeReceptionist');
    });

    // Khusus super_admin & resepsionis
    Route::middleware(['auth', 'role:super_admin,resepsionis'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Routes Item
        Route::get('/item', [ItemController::class, 'index'])->name('item');
        Route::get('/item/create', [ItemController::class, 'create'])->name('item.create');
        Route::get('/item/edit/{id}', [ItemController::class, 'edit'])->name('item.edit');
        Route::post('/item', [ItemController::class, 'store'])->name('item.store');
        Route::get('/item/{id}', [ItemController::class, 'show'])->name('item.show');
        Route::put('/item/{id}', [ItemController::class, 'update'])->name('item.update');
        Route::delete('/item/{id}', [ItemController::class, 'destroy'])->name('item.destroy');

        // Routes Category
        Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
        Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
        Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
        Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

        // Routes Location
        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::get('/locations/{id}', [LocationController::class, 'show'])->name('locations.show');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::get('/locations/edit/{id}', [LocationController::class, 'edit'])->name('locations.edit');
        Route::put('/locations/{id}', [LocationController::class, 'update'])->name('locations.update');
        Route::get('/locations/export/pdf', [LocationController::class, 'exportPdf'])->name('locations.export.pdf');
        Route::delete('/locations/{id}', [LocationController::class, 'destroy'])->name('locations.destroy');

        Route::get('/locations/{id}/rooms', [RoomController::class, 'byLocation'])->name('rooms.byLocation');
        Route::get('/rooms/{id}/items', [ItemController::class, 'byRoom'])->name('items.byRoom');

        // Routes Room
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::get('/rooms/edit/{id}', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('rooms.destroy');
        Route::get('/rooms/export/pdf', [RoomController::class, 'exportPdf'])->name('rooms.export.pdf');
        Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');
        


        Route::get('/category/export-pdf', [CategoryController::class, 'exportPdf'])->name('categories.export.pdf');


        // Routes Borrow
        Route::get('/borrow', [ItemLoanController::class, 'index'])->name('borrow.index');
        Route::get('/borrow/export-pdf', [ItemLoanController::class, 'exportPdf'])->name('borrow.export.pdf');
        Route::get('/borrow/export-excel', [ItemLoanController::class, 'exportExcel'])->name('borrow.export.excel');
        Route::get('/borrow/{id}', [ItemLoanController::class, 'show'])->name('borrow.show');
        Route::patch('/borrow/{id}/confirm', [AssetController::class, 'confirmReturn'])->name('borrow.confirm');
        Route::patch('/borrow/{id}/reject', [AssetController::class, 'rejectReturn'])->name('borrow.reject');

        Route::get('/borrow-room', [RoomLoanController::class, 'index'])->name('borrow.room.index');
        Route::get('/borrow-room/{id}', [RoomLoanController::class, 'show'])->name('room-loans.show');
        Route::get('/borrow-room/export-pdf', [RoomLoanController::class, 'exportPdf'])->name('borrow.room.export.pdf');

        Route::patch('/item-loans/{id}/return', [ItemLoanController::class, 'return'])->name('item_loans.return');
        Route::get('/item-loans', [ItemLoanController::class, 'index'])->name('item_loans.index');

        // Consumable Assets Routes
        Route::resource('consumable-assets', ConsumableAssetController::class);

        // Consumable Assets Export Routes
        Route::get('/consumable-assets-export/pdf', [ConsumableAssetController::class, 'exportPdf'])->name('consumable-assets.export.pdf');
        Route::get('/consumable-assets-export/excel', [ConsumableAssetController::class, 'exportExcel'])->name('consumable-assets.export.excel');

        // Stock Transaction Routes
        Route::get('/stock-transactions', [StockTransactionController::class, 'index'])->name('stock-transactions.index');
        Route::get('/stock-transactions/stock-in', [StockTransactionController::class, 'stockInForm'])->name('stock-transactions.stock-in-form');
        Route::post('/stock-transactions/stock-in', [StockTransactionController::class, 'stockIn'])->name('stock-transactions.stock-in');
        Route::get('/stock-transactions/stock-out', [StockTransactionController::class, 'stockOutForm'])->name('stock-transactions.stock-out-form');
        Route::post('/stock-transactions/stock-out', [StockTransactionController::class, 'stockOut'])->name('stock-transactions.stock-out');
        Route::get('/api/consumable-assets/{id}', [StockTransactionController::class, 'getAssetDetails'])->name('api.consumable-assets.details');

        // Stock Transactions Export Routes
        Route::get('/stock-transactions-export/pdf', [StockTransactionController::class, 'exportPdf'])->name('stock-transactions.export.pdf');
        Route::get('/stock-transactions-export/excel', [StockTransactionController::class, 'exportExcel'])->name('stock-transactions.export.excel');

        // Stock Planning Routes
        Route::get('/stock-plannings', [StockPlanningController::class, 'index'])->name('stock-plannings.index');
        Route::get('/stock-plannings/create', [StockPlanningController::class, 'create'])->name('stock-plannings.create');
        Route::post('/stock-plannings', [StockPlanningController::class, 'store'])->name('stock-plannings.store');
        Route::get('/stock-plannings/{id}', [StockPlanningController::class, 'show'])->name('stock-plannings.show');
        Route::get('/stock-plannings/{id}/edit', [StockPlanningController::class, 'edit'])->name('stock-plannings.edit');
        Route::put('/stock-plannings/{id}', [StockPlanningController::class, 'update'])->name('stock-plannings.update');
        Route::delete('/stock-plannings/{id}', [StockPlanningController::class, 'destroy'])->name('stock-plannings.destroy');
        Route::post('/stock-plannings/{id}/update-status', [StockPlanningController::class, 'updateStatus'])->name('stock-plannings.update-status');
        Route::get('/stock-alerts', [StockPlanningController::class, 'alerts'])->name('stock-plannings.alerts');

    });

    Route::patch('/items/{item}/toggle-borrowable', [ItemController::class, 'toggleBorrowable'])->name('items.toggle-borrowable');

    // Item routes
    Route::get('/items/export-pdf', [ItemController::class, 'exportPdf'])->name('items.export-pdf');

    // Trash/Recycle Bin Routes (Super Admin Only)
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/', [App\Http\Controllers\TrashController::class, 'index'])->name('index');
        Route::get('/{type}', [App\Http\Controllers\TrashController::class, 'showByType'])->name('show-by-type');
        Route::post('/restore', [App\Http\Controllers\TrashController::class, 'restore'])->name('restore');
        Route::post('/bulk-restore', [App\Http\Controllers\TrashController::class, 'bulkRestore'])->name('bulk-restore');
        Route::get('/audit-logs', [App\Http\Controllers\TrashController::class, 'auditLogs'])->name('audit-logs');
    });