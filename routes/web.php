<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\ProductController as SanPhamController;
use App\Http\Controllers\frontend\ContactController as LienHeController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\CheckoutController;
use App\Http\Controllers\frontend\PostController as BaiVietController;

use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\BannerController;
use App\Http\Controllers\backend\BrandController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\ContactController;
use App\Http\Controllers\backend\MenuController;
use App\Http\Controllers\backend\OrderController;
use App\Http\Controllers\backend\OrderdetailController;
use App\Http\Controllers\backend\PostController;
use App\Http\Controllers\backend\ProductController;
use App\Http\Controllers\backend\TopicController;
use App\Http\Controllers\backend\UserController;




Route::get('/', [HomeController::class, 'index'])->name('site.home');
Route::get('/san-pham', [SanPhamController::class, 'index'])->name('site.product');
Route::get('/ajaxproduct', [SanPhamController::class, 'ajaxproduct'])->name('site.ajaxproduct');

Route::get('/san-pham/{slug}', [SanPhamController::class, 'detail'])->name('site.product_detail');
Route::post('/muangay/{id}', [SanPhamController::class, 'buyNow'])->name('buy_now');
Route::get('/products/search', [SanPhamController::class, 'search'])->name('products.search');
Route::get('/lien-he', [LienHeController::class, 'index'])->name('site.contact');
Route::post('/lien-he', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/bai-viet', [BaiVietController::class, 'index'])->name('posts.index');
Route::get('/bai-viet/{slug}', [BaiVietController::class, 'show'])->name('posts.show');

Route::get('/lien-he', [HomeController::class, 'viewContact'])->name('view.contact');
Route::get('/gioi-thieu', [HomeController::class, 'viewIntroduce'])->name('view.introduce');
Route::get('/xem-san-pham', [HomeController::class, 'viewProduct'])->name('view.product');
Route::get('/', [HomeController::class, 'viewHome'])->name('view.home');

// Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
// Route::post('/login', [AuthenticatedSessionController::class, 'store']);
// Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
// Route::post('/register', [RegisteredUserController::class, 'store']);
// Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::prefix('cart')->name('frontend.cart.')->group(function () {
    // Trang giỏ hàng
    Route::get('/', [CartController::class, 'index'])->name('index');

    // Thêm sản phẩm vào giỏ
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add');

    // Xóa sản phẩm khỏi giỏ
    Route::post('/remove/{id}', [CartController::class, 'remove'])->name('remove');

    // Tăng/giảm số lượng sản phẩm trong giỏ
    Route::post('/update/{id}', [CartController::class, 'update'])->name('update');

    // Mua ngay 1 sản phẩm (xóa giỏ cũ)
    Route::post('/buynow/{id}', [CartController::class, 'buyNow'])->name('buynow');

    // Giao diện thanh toán
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

    // Xử lý đặt hàng
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});


Route::prefix("admin")->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix("banner")->group(function () {
        Route::get('/trash', [BannerController::class, 'trash'])->name('banner.trash');
        Route::get('/status/{banner}', [BannerController::class, 'status'])->name('banner.status');
        Route::get('/delete/{banner}', [BannerController::class, 'delete'])->name('banner.delete');
        Route::get('/restore/{banner}', [BannerController::class, 'restore'])->name('banner.restore');
        Route::get('/show/{banner}', [BannerController::class, 'show'])->name('banner.show');

    });
    Route::resource('banner', BannerController::class);

    Route::prefix("brand")->group(function () {
        Route::get('/trash', [BrandController::class, 'trash'])->name('brand.trash');
        Route::get('/status/{brand}', [BrandController::class, 'status'])->name('brand.status');
        Route::get('/destroy/{brand}', [BrandController::class, 'destroy'])->name('brand.destroy');
        Route::get('/delete/{brand}', [BrandController::class, 'delete'])->name('brand.delete');
        Route::get('/restore/{brand}', [BrandController::class, 'restore'])->name('brand.restore');
        Route::get('/show/{brand}', [BrandController::class, 'show'])->name('brand.show');
    });
    Route::resource('brand', BrandController::class);

    Route::prefix("category")->group(function () {
        Route::get('/trash', [CategoryController::class, 'trash'])->name('category.trash');
        Route::get('/status/{category}', [CategoryController::class, 'status'])->name('category.status');
        Route::get('/delete/{category}', [CategoryController::class, 'delete'])->name('category.delete');
        Route::get('/restore/{category}', [CategoryController::class, 'restore'])->name('category.restore');
        Route::get('/show/{category}', [CategoryController::class, 'show'])->name('category.show');
    });
    Route::resource('category', CategoryController::class);

    Route::prefix("contact")->group(function () {
        Route::get('/trash', [ContactController::class, 'trash'])->name('contact.trash');
        Route::get('/status/{contact}', [ContactController::class, 'status'])->name('contact.status');
        Route::get('/delete/{contact}', [ContactController::class, 'delete'])->name('contact.delete');
        Route::get('/restore/{contact}', [ContactController::class, 'restore'])->name('contact.restore');
        Route::get('/show/{contact}', [ContactController::class, 'show'])->name('contact.show');
    });
    Route::resource('contact', ContactController::class);

    Route::prefix("menu")->group(function () {
        Route::get('/trash', [MenuController::class, 'trash'])->name('menu.trash');
        Route::get('/status/{menu}', [MenuController::class, 'status'])->name('menu.status');
        Route::get('/delete/{menu}', [MenuController::class, 'delete'])->name('menu.delete');
        Route::get('/restore/{menu}', [MenuController::class, 'restore'])->name('menu.restore');
        Route::get('/show/{menu}', [MenuController::class, 'show'])->name('menu.show');
    });
    Route::resource('menu', MenuController::class);

    Route::prefix("order")->group(function () {
        Route::get('/trash', [OrderController::class, 'trash'])->name('order.trash');
        Route::get('/status/{order}', [OrderController::class, 'status'])->name('order.status');
        Route::get('/delete/{order}', [OrderController::class, 'delete'])->name('order.delete');
        Route::get('/restore/{order}', [OrderController::class, 'restore'])->name('order.restore');
        Route::get('/show/{order}', [OrderController::class, 'show'])->name('order.show');
    });
    Route::resource('order', OrderController::class);

    Route::resource('orderdetail', OrderdetailController::class);

    Route::prefix("post")->group(function () {
        Route::get('/trash', [PostController::class, 'trash'])->name('post.trash');
        Route::get('/status/{post}', [PostController::class, 'status'])->name('post.status');
        Route::get('/delete/{post}', [PostController::class, 'delete'])->name('post.delete');
        Route::get('/restore/{post}', [PostController::class, 'restore'])->name('post.restore');
        Route::get('/show/{post}', [PostController::class, 'show'])->name('post.show');
    });
    Route::resource('post', PostController::class);

    Route::prefix("product")->group(function () {
        Route::get('/trash', [ProductController::class, 'trash'])->name('product.trash');
        Route::get('/status/{product}', [ProductController::class, 'status'])->name('product.status');
        Route::get('/delete/{product}', [ProductController::class, 'delete'])->name('product.delete');
        Route::get('/restore/{product}', [ProductController::class, 'restore'])->name('product.restore');
        Route::get('/show/{product}', [ProductController::class, 'show'])->name('product.show');
    });
    Route::resource('product', ProductController::class);

    Route::prefix("topic")->group(function () {
        Route::get('/trash', [TopicController::class, 'trash'])->name('topic.trash');
        Route::get('/status/{topic}', [TopicController::class, 'status'])->name('topic.status');
        Route::get('/delete/{topic}', [TopicController::class, 'delete'])->name('topic.delete');
        Route::get('/restore/{topic}', [TopicController::class, 'restore'])->name('topic.restore');
        Route::get('/show/{topic}', [TopicController::class, 'show'])->name('topic.show');
    });
    Route::resource('topic', TopicController::class);

    Route::prefix("user")->group(function () {
        Route::get('/trash', [UserController::class, 'trash'])->name('user.trash');
        Route::get('/status/{user}', [UserController::class, 'status'])->name('user.status');
        Route::get('/delete/{user}', [UserController::class, 'delete'])->name('user.delete');
        Route::get('/restore/{user}', [UserController::class, 'restore'])->name('user.restore');
        Route::get('/show/{user}', [UserController::class, 'show'])->name('user.show');
    });
    Route::resource('user', UserController::class);
});
