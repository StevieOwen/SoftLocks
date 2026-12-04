<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ExpenseController;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.store');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin/dashboard', 'dashboard')->name('admin.dashboard');
        Route::get('/admin/users', 'users')->name('admin.users');
        Route::post('/admin/users', 'storeUser')->name('admin.users.store');
        Route::patch('/admin/users/{user}', 'updateUser')->name('admin.users.update');
        Route::delete('/admin/users/{user}', 'deleteUser')->name('admin.users.delete');

        Route::get('admin/settings', 'settings')->name('admin.settings');
    });
    // Add more admin routes here
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::controller(ManagerController::class)->group(function () {
        Route::get('/manager/dashboard', 'dashboard')->name('manager.dashboard');

     // Add more manager routes here
    });
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::controller(ProductController::class)->group(function () {
        
        Route::get('/manager/products', 'products')->name('manager.products');
        Route::post('/manager/products', 'storeProduct')->name('manager.products.store');
        Route::patch('/manager/products/{product}', 'updateProduct')->name('manager.products.update');
        Route::delete('/manager/products/{product}', 'deleteProduct')->name('manager.products.delete');

        Route::get('/manager/product_categories', 'productCategories')->name('manager.product_categories');
        Route::post('/manager/product_categories', 'storeProductCategory')->name('manager.product_categories.store');
        Route::patch('/manager/product_categories/{category}', 'updateProductCategory')->name('manager.product_categories.update');
        Route::delete('/manager/product_categories/{category}', 'deleteProductCategory')->name('manager.product_categories.delete');

    });
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::controller(PurchaseController::class)->group(function () {

    Route::get('/manager/purchases', 'purchases')->name('manager.purchases');
    Route::post('/manager/purchases', 'storePurchase')->name('manager.purchases.store');
    Route::patch('/manager/purchases/{purchase}', 'updatePurchase')->name('manager.purchases.update');
    Route::delete('/manager/purchases/{purchase}', 'deletePurchase')->name('manager.purchases.delete');
    Route::post('/manager/purchases/{purchase}/confirm_0rder','confirmOrder')->name('manage.purchases.confirm_order');
    Route::post('/manager/purchases/{purchase}/confirm_reception','confirmReception')->name('manage.purchases.confirm_reception');
    Route::post('/manager/purchases/{purchase}/cancell','cancellPurchase')->name('manage.purchases.cancel');     
    });
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::controller(ExpenseController::class)->group(function () {
    Route::get('/manager/expenses','expenses')->name('manager.expenses');
    Route::post('/manager/expenses/store','storeExpenses')->name("manager.expenses.store");
    Route::patch('/manager/expenses/update/{expenses}','updateExpenses')->name('manager.expenses.update');
    Route::delete('manager/expenses/{expenses}','deleteExpenses')->name('manager.expenses.delete');

     
    Route::post('/manager/expenses_category/store','storeExpensesCategory')->name("manager.expenses_category.store");
    Route::patch('/manager/expenses_category/update/{expense_category}','updateExpensesCategory')->name('manager.expenses_category.update');
    Route::delete('manager/expenses_category/{expense_category}','deleteExpenseCategory')->name('manager.expenses_category.delete');

         
    });
});