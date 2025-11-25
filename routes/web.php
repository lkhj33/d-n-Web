<?php

use App\Http\Controllers\CategoryProduct;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\BrandProduct;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ThankYouController;
use App\Http\Controllers\CartController;


//frontend
Route::get('/', 'App\Http\Controllers\HomeController@index');
Route::get('/trang-chu', 'App\Http\Controllers\HomeController@index');


//danh muc san pham
Route::get('/danh-muc-san-pham/{category_id}', 'App\Http\Controllers\CategoryProduct@show_category_home');
Route::get('/thuong-hieu-san-pham/{brand_product_id}', 'App\Http\Controllers\BrandProduct@show_brand_home');
Route::get('/chi-tiet-san-pham/{product_id}', 'App\Http\Controllers\ProductController@details_product');





//backend
Route::get('/admin', 'App\Http\Controllers\AdminController@index');
Route::get('/dashboard', 'App\Http\Controllers\AdminController@show_dashboard');
Route::get('/logout', 'App\Http\Controllers\AdminController@logout');
Route::post('/admin-dashboard', 'App\Http\Controllers\AdminController@dashboard');


//category
Route::get('/add-category-product', [CategoryProduct::class, 'add_category_product']);
Route::get('/all-category-product', [CategoryProduct::class, 'all_category_product']);
Route::post('/save-category-product', [CategoryProduct::class, 'save_category_product']);

Route::get('/delete-category-product/{category_id}', [CategoryProduct::class, 'delete_category_product']);
Route::get('/unactive-category-product/{category_id}', [CategoryProduct::class, 'unactive_category_product']);  

Route::get('/active-category-product/{category_id}', [CategoryProduct::class, 'active_category_product']);

Route::post('/update-category-product/{category_id}', [CategoryProduct::class, 'update_category_product']);
Route::get('/edit-category-product/{category_id}', [CategoryProduct::class, 'edit_category_product']);

//BrandProduct
Route::get('/add-brand-product', [BrandProduct::class, 'add_brand_product']);
Route::get('/edit-brand-product/{brand_product_id}', [BrandProduct::class, 'edit_brand_product']);
Route::get('/delete-brand-product/{brand_product_id}', [BrandProduct::class, 'delete_brand_product']);
Route::get('/all-brand-product', [BrandProduct::class, 'all_brand_product']);

Route::get('/unactive-brand-product/{brand_product_id}', [BrandProduct::class, 'unactive_brand_product']);
Route::get('/active-brand-product/{brand_product_id}', [BrandProduct::class, 'active_brand_product']);

Route::post('/save-brand-product', [BrandProduct::class, 'save_brand_product']);
Route::post('/update-brand-product/{brand_product_id}', [BrandProduct::class, 'update_brand_product']);


//Product
Route::get('/add-product', [ProductController::class, 'add_product']);
Route::get('/edit-product/{product_id}', [ProductController::class, 'edit_product']);
Route::get('/delete-product/{product_id}', [ProductController::class, 'delete_product']);
Route::get('/all-product', [ProductController::class, 'all_product']);

Route::get('/unactive-product/{product_id}', [ProductController::class, 'unactive_product']);
Route::get('/active-product/{product_id}', [ProductController::class, 'active_product']);

Route::post('/save-product', [ProductController::class, 'save_product']);
Route::post('/update-product/{product_id}', [ProductController::class, 'update_product']);

//cart
Route::post('/save-cart', 'App\Http\Controllers\CartController@save_cart');
Route::get('/show_cart', [App\Http\Controllers\CartController::class, 'show_cart']);
Route::post('/update-cart', [App\Http\Controllers\CartController::class, 'update_cart']);
Route::post('/delete-cart', [App\Http\Controllers\CartController::class, 'delete_cart']);


//checkout
Route::get('/login-checkout', [App\Http\Controllers\CheckoutController::class, 'login_checkout']);
Route::get('/logout-checkout', [App\Http\Controllers\CheckoutController::class, 'logout_checkout']);

Route::post('/add-customer', [App\Http\Controllers\CheckoutController::class, 'add_customer']);
Route::post('/login-customer', [App\Http\Controllers\CheckoutController::class, 'login_customer']);

Route::post('/order-place', [App\Http\Controllers\CheckoutController::class, 'order_place']);
Route::get('/thank-you', [CheckoutController::class, 'thank_you']);

Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'checkout']);
Route::post('/save_checkout_customer', [CheckoutController::class, 'save_checkout_customer']);

Route::get('/payment', [App\Http\Controllers\CheckoutController::class, 'payment']);


//AJAX
Route::post('/add-to-cart-ajax', [CartController::class, 'addToCartAjax']);