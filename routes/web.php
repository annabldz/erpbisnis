<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\ImportExportController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/search', SearchController::class)->name('search');
    Route::get('/docs', DocsController::class)->name('docs');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('items', ItemController::class);
    Route::resource('contacts', ContactController::class)->except(['show']);
    Route::resource('departments', DepartmentController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class);
    Route::resource('attendance', AttendanceController::class)->except(['show']);
    Route::resource('leave-requests', LeaveRequestController::class);
    Route::post('leave-requests/{leave_request}/approve', [LeaveRequestController::class, 'approve'])->middleware('adminOrSuperadmin')->name('leave-requests.approve');
    Route::post('leave-requests/{leave_request}/reject', [LeaveRequestController::class, 'reject'])->middleware('adminOrSuperadmin')->name('leave-requests.reject');
    Route::resource('stock-transactions', StockTransactionController::class)->except(['show']);
    Route::resource('sales-orders', SalesOrderController::class);
    Route::post('sales-orders/{sales_order}/confirm', [SalesOrderController::class, 'confirm'])->name('sales-orders.confirm');
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::post('purchase-orders/{purchase_order}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
    Route::get('reports/stock-transactions', [ReportController::class, 'stockTransactions'])->name('reports.stock-transactions');
    Route::get('reports/sales-orders', [ReportController::class, 'salesOrders'])->name('reports.sales-orders');
    Route::get('reports/purchase-orders', [ReportController::class, 'purchaseOrders'])->name('reports.purchase-orders');

    Route::middleware('superadmin')->group(function () {
        Route::post('categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
        Route::delete('categories/{category}/force', [CategoryController::class, 'forceDelete'])->name('categories.force-delete');

        Route::post('items/{item}/restore', [ItemController::class, 'restore'])->name('items.restore');
        Route::delete('items/{item}/force', [ItemController::class, 'forceDelete'])->name('items.force-delete');

        Route::post('contacts/{contact}/restore', [ContactController::class, 'restore'])->name('contacts.restore');
        Route::delete('contacts/{contact}/force', [ContactController::class, 'forceDelete'])->name('contacts.force-delete');

        Route::post('departments/{department}/restore', [DepartmentController::class, 'restore'])->name('departments.restore');
        Route::delete('departments/{department}/force', [DepartmentController::class, 'forceDelete'])->name('departments.force-delete');

        Route::post('employees/{employee}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
        Route::delete('employees/{employee}/force', [EmployeeController::class, 'forceDelete'])->name('employees.force-delete');

        Route::post('sales-orders/{sales_order}/restore', [SalesOrderController::class, 'restore'])->name('sales-orders.restore');
        Route::delete('sales-orders/{sales_order}/force', [SalesOrderController::class, 'forceDelete'])->name('sales-orders.force-delete');

        Route::post('purchase-orders/{purchase_order}/restore', [PurchaseOrderController::class, 'restore'])->name('purchase-orders.restore');
        Route::delete('purchase-orders/{purchase_order}/force', [PurchaseOrderController::class, 'forceDelete'])->name('purchase-orders.force-delete');

        Route::get('admin/import-export', [ImportExportController::class, 'index'])->name('admin.import-export');
        Route::post('admin/export/{entity}', [ImportExportController::class, 'export'])->name('admin.export');
        Route::post('admin/import/{entity}', [ImportExportController::class, 'import'])->name('admin.import');

        Route::get('admin/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit-logs');

        Route::get('admin/users', [UserManagementController::class, 'index'])->name('admin.users');
        Route::patch('admin/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('admin.users.role');
    });
});
