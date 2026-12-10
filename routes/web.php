<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CustomerController;


Route::controller(CustomerController::class)->group(function(){

    Route::get('/', 'products')->name('customer.products');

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
        Route::patch('/admin/settings','updateProfile')->name('admin.settings.update');
        Route::patch('/admin/settings/password', 'updatePassword')->name('admin.settings.password');
    });
});


Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::controller(ManagerController::class)->group(function () {
        Route::get('/manager/dashboard', 'dashboard')->name('manager.dashboard');
        Route::get('manager/orders','orders')->name('manager.orders');
        Route::get('/manager/sales-receipt','sales_receipt')->name('manager.sales-receipts');
        Route::get('/manager/sales-receipts/{receipt}/download', 'downloadSalesReceipt')
                ->name('manager.sales_receipts.download');
        Route::get('/manager/stock-receipts','stock_receipts')->name('manager.stock-receipts');
        Route::get('/manager/sales-receipts/{receipt}/download', 'downloadStockReceipt')
                ->name('manager.stock_receipts.download');
        Route::get('/manager/inventory-movements','inventory_movements')->name('manager.inventory-movements');
        Route::get('/manager/settings','settings')->name('manager.settings');

        Route::patch('/manager/settings/{user}/update','updateuser')->name('manager.update');
        Route::patch('/manager/settings/{user}/update/password','updatePassword')->name('manager.update_password');

    });



    Route::controller(ProductController::class)->group(function () {
        
        Route::get('/manager/products', 'products')->name('manager.products');
        Route::post('/manager/products', 'storeProduct')->name('manager.products.store');
        Route::patch('/manager/products/{product}', 'updateProduct')->name('manager.products.update');
        Route::delete('/manager/products/{product}', 'deleteProduct')->name('manager.products.delete');

        Route::post('/manager/product_categories', 'storeProductCategory')->name('manager.product_categories.store');
        Route::patch('/manager/product_categories/{category}', 'updateProductCategory')->name('manager.product_categories.update');
        Route::delete('/manager/product_categories/{category}', 'deleteProductCategory')->name('manager.product_categories.delete');

    });

    Route::controller(PurchaseController::class)->group(function () {

        Route::get('/manager/purchases', 'purchases')->name('manager.purchases');
        Route::post('/manager/purchases', 'storePurchase')->name('manager.purchases.store');
        Route::patch('/manager/purchases/{purchase}', 'updatePurchase')->name('manager.purchases.update');
        Route::delete('/manager/purchases/{purchase}', 'deletePurchase')->name('manager.purchases.delete');
        Route::post('/manager/purchases/{purchase}/confirm_0rder','confirmOrder')->name('manager.purchases.confirm_order');
        Route::post('/manager/purchases/{purchase}/confirm_reception','confirmReception')->name('manager.purchases.confirm_reception');
        Route::post('/manager/purchases/{purchase}/cancell','cancellPurchase')->name('manager.purchases.cancel');     
    });

    Route::controller(ExpenseController::class)->group(function () {
        Route::get('/manager/expenses','expenses')->name('manager.expenses');
        Route::post('/manager/expenses/store','storeExpenses')->name("manager.expenses.store");
        Route::patch('/manager/expenses/update/{expenses}','updateExpenses')->name('manager.expenses.update');
        Route::delete('manager/expenses/{expenses}','deleteExpenses')->name('manager.expenses.delete');

        
        Route::post('/manager/expenses_category/store','storeExpensesCategory')->name("manager.expenses_category.store");
        Route::patch('/manager/expenses_category/update/{expense_category}','updateExpensesCategory')->name('manager.expenses_category.update');
        Route::delete('manager/expenses_category/{expense_category}','deleteExpenseCategory')->name('manager.expenses_category.delete');

         
    });

    Route::controller(OrderController::class)->group(function () {
        Route::patch('/orders/{order}/delivery-fee', 'updateDeliveryFee')->name('orders.delivery-fee');
        Route::post('/orders/{order}/payment', 'recordPayment')->name('orders.payment');
        Route::post('/orders/{order}/confirm', 'confirm')->name('orders.confirm');
        Route::patch('/orders/{order}/status', 'updateStatus')->name('orders.status');
    });

    Route::controller(NotificationController::class)->group(function(){
        Route::get('/manager/notifications', 'notifications')
            ->name('manager.notifications');

        Route::patch('/manager/notifications/{notification}/read', 'markNotificationAsRead')
            ->name('manager.notifications.read');

        Route::patch('/manager/notifications/read-all', 'markAllNotificationsAsRead')
            ->name('manager.notifications.read_all');

    });
});


Route::controller(OrderController::class)->group(function () {

    Route::get('/orders/{order}','show')->name('orders.show');
    Route::get('/my-orders', 'customerOrders')->name('customer.orders');
    Route::get('/orders/index','index')->name('orders.index');
    Route::post('/orders/store','store')->name('orders.store');
    Route::post('/orders/buy-now','buyNow')->name('orders.buyNow');

});

Route::controller(CartController::class)->group(function () {

    Route::get('/customer/carts','carts')->name('cart.index');
    Route::post('/customer/cart/add/{product}','store')->name('cart.store');
    Route::patch('/customer/cart/{cart_item}','update')->name('cart.update');
    Route::delete('/customer/cart/{cart_item}','destroy')->name('cart.destroy');



});

Route::controller(CheckoutController::class)->group(function () {

        Route::get('/checkout','index')->name('checkout.index');
        Route::post('/checkout','store')->name('checkout.store');
        Route::post('/buy-now/{product}','buyNow')->name('checkout.buy-now');


});
