<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\userController;
use App\Models\SellerNotification;
use Illuminate\Support\Facades\Route;

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'loginView'])->name('user.login');
        Route::get('/register', [AuthController::class, 'register'])->name('user.register');
        Route::post('/loginCheck', [AuthController::class, 'login'])->name('login.submit');
        Route::post('/store', [AuthController::class, 'store'])->name('user.store');

        Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('forgot.form');
        Route::post('/forgot-password', [AuthController::class, 'sendForgotEmail'])->name('forgot.send');
    });


        Route::middleware(['auth'])->group(function () {
        Route::post('/logout',[AuthController::class,'logout'])->name('logout');

        Route::get('/change-pass',[AuthController::class,'change_pass'])->name('change_pass');
        Route::post('/update-pass',[AuthController::class,'update_pass'])->name('update_pass');



        // User Profile Edit
        Route::get('/user/profile/edit', [userController::class, 'editProfile'])->name('user.profile.edit');
        Route::put('/user/profile/update', [userController::class, 'updateProfile'])->name('user.profile.update');

        // User Dashboard (Normal user)
        Route::get('/user/dashboard', function () {
            return view('user.dashboard');
        })->name('user.dashboard');

        // Admin Dashboard
        // Route::get('/admin/dashboard', function () {
        //     return view('admin.dashboard');
        // })->name('admin.dashboard')->middleware('admin');
        Route::get('/admin/dashboard', [userController::class, 'adminDashboard'])
        ->name('admin.dashboard')->middleware('admin');

        // Admin Profile Edit
        Route::get('/admin/profile/edit', [userController::class, 'adminEditProfile'])->name('admin.profile.edit')->middleware('admin');
        Route::put('/admin/profile/update', [userController::class, 'adminUpdateProfile'])->name('admin.profile.update')->middleware('admin');

    });



       Route::middleware(['auth','admin'])->group(function () {
       Route::get('/getUsers',[userController::class,'getUsers'])->name('user.view');
       Route::get('/user/profile/{id}',[userController::class,'user_profile'])->name('user.profile');
       Route::get('/userAdd',[userController::class,'add'])->name('user.add');
       Route::post('Add users',[userController::class,'store'])->name('admin.store');
       Route::get('/users/edit/{id}',[userController::class,'userEdit'])->name('user.edit');
       Route::put('/user/update/{id}',[userController::class,'userUpdate'])->name('user.update');
       Route::delete('users/delete/{id}',[userController::class,'userdelete'])->name('user.delete');
       Route::get('users/export', [UserController::class, 'exportUsers'])->name('users.export');
                // count the all users and products


    });

    // Route::get();





    Route::middleware(['auth'])->group(function () {
        Route::get('/products',[ProductController::class,'getProducts'])->name('product.view');
        Route::get('/add-products',[ProductController::class,'AddProducts'])->name('product.add');
        Route::post('/store-products',[ProductController::class,'StoreProducts'])->name('product.store');

        Route::get('/products/{id}', [ProductController::class, 'viewProducts'])->name('products.show');
        Route::get('/products/{id}/edit', [ProductController::class, 'editProducts'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'updateProducts'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroyProducts'])->name('products.destroy');
        
        // Route::post('products/import', [ProductController::class, 'importProducts'])->name('products.import');

    });
// products.store



        // customer buy products

    Route::get('/Allproducts', [customerController::class, 'index'])->name('products.index');
    Route::post('/Addproduct-cart', [customerController::class, 'addproduct_cart'])->name('products-cart.store');
    Route::get('/view-cart', [customerController::class, 'viewCart'])->name('products-cart.view');
    Route::delete('/delete-cart/{key}', [customerController::class, 'deleteCart'])->name('cart.delete');
    Route::put('/update-cart/{key}', [customerController::class, 'updateCart'])->name('cart.update');


    // cofirm order
    Route::post('/confirm-order', [OrderController::class, 'confirmOrder'])->name('order.confirm');
    Route::post('/confirm-order-guest', [OrderController::class, 'confirmOrderGuest'])->name('order.guest.confirm');
    Route::get('/order-success', [OrderController::class, 'success'])->name('order.success');

    
    // check notification for sold product
    Route::middleware(['auth'])->group(function() {
        Route::get('/seller/notifications', [SellerNotification::class, 'index'])->name('seller.notifications');
    });

    // Seller ke orders dekhne ka route
    Route::middleware(['auth'])->group(function(){
    Route::get('/seller/orders', [OrderController::class, 'sellerOrders'])->name('seller.orders');
    Route::post('/seller/order/confirm/{orderItem}', [OrderController::class, 'SellerconfirmOrder'])->name('seller.order.confirm');
        
    });




    




    

