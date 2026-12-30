<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');// thực hiện routing login get dùng hàm showlogin 
Route::post('/login', [AuthController::class, 'login']); // routing post tại trang login thực hiện func login

// manager và staff
//  thực hiện middleware check role từ post của trang login được gửi chỉ cần role thuộc trong mảng truyền vào lập tực chạy nhóm routing
//  - Tất cả Route trong nhóm đều phải đi qua auth và checkrole.
// - Không cần khai báo Middleware nhiều lần.
// route::get('staff',function()
// {
//     return view('staff.index');
// // })->middleware(AdminMiddleware::class .':staff')->name('staff');
// ///////////////////////

// Route::get('/products', ...);       // Lấy dữ liệu
// Route::post('/products', ...);      // Tạo dữ liệu
// Route::put('/products/{id}', ...);  // Cập nhật toàn bộ
// Route::patch('/products/{id}', ...);// Cập nhật một phần
// Route::delete('/products/{id}', ...);// Xóa dữ liệu
// Route::options('/products', ...);   // Kiểm tra phương thức hỗ trợ
// Mọi request vào các route trong nhóm đều phải qua auth (đã đăng nhập)
// và CheckRole (tài khoản chưa bị khóa, role là manager hoặc staff).
Route::middleware(['auth', CheckRole::class.':manager,staff'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');    // khai báo một post thuc hien logout
    Route::middleware(CheckRole::class.':staff')->group(function () {
        Route::view('/staff', 'staff.index')->name('staff.index');
    });// mở thẳng view staff/index, không cần controller
    Route::resource('customers', CustomerController::class)->except('show');// ngoai tru show 
    Route::resource('orders', OrderController::class)->only('index', 'create', 'store', 'show');// chi dinh cac chuc nang
    Route::get('/products', [ProductController::class, 'index'])->name('products.index'); //routing co ten products.index lay du lieu get qua phuong thuc index
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    
    // chỉ manager
    Route::middleware(CheckRole::class.':manager')->group(function () {
        Route::get('/manager', [ManagerController::class, 'index'])->name('manager.index');
        Route::resource('users', UserController::class)->except('show');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::post('/brands', [CategoryController::class, 'storeBrand'])->name('brands.store');

        Route::resource('products', ProductController::class)->except('index', 'show');
        Route::post('/products/{product}/variants', [ProductController::class, 'storeVariant'])->name('variants.store');

        Route::get('/stock/create', [StockController::class, 'create'])->name('stock.create');
        Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
    });
});