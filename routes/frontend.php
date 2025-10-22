<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

use App\Http\Controllers\{AccountController,
    AccountVendorController,
    CartController,
    CheckoutController,
    OfferController,
    PageController,
    PaymentController,
    ShopController};

use App\Http\Controllers\UserAuth\{ForgotPasswordController,
    LoginController,
    RegisterController,
    ResetPasswordController,
    VerificationController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Auth::routes();

Route::get('/get-cart-content', [CartController::class, 'getCartContent'])->name('cart.content');


Route::as('user.')->group(function () {
    Route::get('register'                , [RegisterController::class       , 'showRegistrationForm'])->name('register');
    Route::post('register'               , [RegisterController::class       , 'register'])->name('register.submit');
    Route::get('login'                   , [LoginController::class          , 'showLoginForm'])->name('login');
    Route::post('login'                  , [LoginController::class          , 'login'])->name('login.submit');
    Route::post('logout'                 , [LoginController::class          , 'logout'])->name('logout');
    Route::get('password/reset'          , [ForgotPasswordController::class , 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email'         , [ForgotPasswordController::class , 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}'  , [ResetPasswordController::class  , 'showResetForm'])->name('password.reset');
    Route::post('password/reset'         , [ResetPasswordController::class  , 'reset'])->name('password.update');
    Route::get('email/verify'            , [VerificationController::class   , 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class   , 'verify'])->name('verification.verify');
    Route::post('email/resend'           , [VerificationController::class   , 'resend'])->name('verification.resend');
});

Route::group([

    'prefix'     => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'isActiveLocale']], function() {

    Route::get('/'                                  , [PageController::class, 'index'])->name('home');
    Route::get('/home'                              , [PageController::class, 'index'])->name('home');
    Route::get('/search/{query?}'                   , [PageController::class, 'search'])->name('search');
    Route::get('/about'                             , [PageController::class, 'staticPage'])->name('about');
    Route::get('/privacy-policy'                    , [PageController::class, 'staticPage'])->name('policy');
    Route::get('/terms-conditions'                  , [PageController::class, 'staticPage'])->name('terms');
    Route::get('/contact-us'                        , [PageController::class, 'staticPage'])->name('contact');
    Route::post('/contact-us'                       , [PageController::class, 'contact']);
    Route::get('/currency/{id}'                     , [PageController::class, 'currency'])->name('currency');

    Route::get('/shop'                              , [ShopController::class, 'index'])->name('shop');
    Route::get('/get-product-info/{product}'        , [ShopController::class, 'info'])->name('product.info');
    Route::post('/get-product-price/{product}'      , [ShopController::class, 'pricing'])->name('product.pricing');
    Route::post('/product-price-quantity/{product}' , [ShopController::class, 'pricingWithQuantity'])->name('product.pricing.quantity');
    Route::post('/change-quantity/{product}'        , [ShopController::class, 'changeQuantity'])->name('product.pricing.quantity.change');
    Route::get('/product/{product}'                 , [ShopController::class, 'product'])->name('product.details');
    Route::get('/cart'                              , [ShopController::class, 'cart'])->name('cart');
    Route::post('/apply-coupon'                     , [ShopController::class, 'applyCoupon'])->name('coupon.apply');
    Route::post('/cancel-coupon'                    , [ShopController::class, 'cancelCoupon'])->name('coupon.cancel');
    Route::get('/wishlist'                          , [ShopController::class, 'wishlist'])->name('wishlist');
    Route::get('/add-to-cart/{product}'             , [ShopController::class, 'addToCart'])->name('cart.add');
    Route::get('/add-to-wishlist/{product}'         , [ShopController::class, 'addToWishlist'])->name('wishlist.add');
    Route::get('/remove-from-cart/{product}'        , [ShopController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/remove-from-wishlist/{product}'    , [ShopController::class, 'removeFromWishlist'])->name('wishlist.remove');
    Route::post('/review/{product}'                 , [ShopController::class, 'review'])->name('make.review');

    Route::get('/offers/{invoice_number}'           , [OfferController::class, 'offer'])->name('offers');

    Route::get('/my-account'                        , [AccountController::class, 'index'])->name('account');
    Route::put('/my-account'                        , [AccountController::class, 'update'])->name('account.update');
    Route::put('/my-address'                        , [AccountController::class, 'updateAddress'])->name('account.address');
    Route::put('/vendor'                            , [AccountVendorController::class, 'vendorDocs'])->name('update.vendor.docs');
    Route::delete('/vendor/docs/{doc}'              , [AccountVendorController::class, 'RemoveVendorDocs'])->name('delete.vendor.docs');

    Route::get('/checkout'                          , [CheckoutController::class, 'checkout'])->name('checkout');
    Route::post('/checkout'                         , [CheckoutController::class, 'pay'])->name('pay');
    Route::get('/checkout/{offer}'                  , [CheckoutController::class, 'checkoutOffer'])->name('checkout.offers');
    Route::post('/checkout/{offer}'                 , [CheckoutController::class, 'payOffer'])->name('pay.offer');

});

Route::get('/egy/callback/{gateway}'               , [PaymentController::class, 'callback']);
Route::post('/egy/webhook'                         , [PaymentController::class, 'webhook']);
