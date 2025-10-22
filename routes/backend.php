<?php

use App\Http\Controllers\Backend\{AttributeController,
    AttributeOptionController,
    BrandController,
    CartController,
    CategoryController,
    CommissionController,
    CouponController,
    DashboardController,
    FlashSaleController,
    ImageController,
    MarketerController,
    MessagesController,
    OrderController,
    PayoutController,
    ProductController,
    ProductSetupController,
    PromotionController,
    ReviewController,
    TagController,
    TaxController,
    UserController,
    VendorController};
use App\Http\Controllers\Core\Backend\{AdminController,
    Auth\ForgotPasswordController,
    Auth\LoginController,
    Auth\RegisterController,
    Auth\ResetPasswordController,
    Auth\VerificationController,
    BackupController,
    CountryController,
    CurrencyController,
    LanguageController,
    MenuBuilderController,
    RoleController,
    SettingController,
    SliderController,
    TranslationController};
use Illuminate\Support\Facades\{Artisan, Route};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::prefix('marketers')->as('backend.')->group(function () {
    Route::get('register'                , [ RegisterController::class , 'showRegistrationForm'])->name('register');
    Route::post('register'               , [ RegisterController::class , 'register'        ])->name('register.submit');
});

Route::prefix('backend')->as('backend.')->group(function (){
    Route::get('login'                   , [ LoginController::class          , 'showLoginForm'       ])->name('login');
    Route::post('login'                  , [ LoginController::class          , 'login'               ])->name('login.submit');
    Route::post('logout'                 , [ LoginController::class          , 'logout'              ])->name('logout');
    Route::get('password/reset'          , [ ForgotPasswordController::class , 'showLinkRequestForm' ])->name('password.request');
    Route::post('password/email'         , [ ForgotPasswordController::class , 'sendResetLinkEmail'  ])->name('password.email');
    Route::get('password/reset/{token}'  , [ ResetPasswordController::class  , 'showResetForm'       ])->name('password.reset');
    Route::post('password/reset'         , [ ResetPasswordController::class  , 'reset'               ])->name('password.update');
    Route::get('email/verify'             ,[ VerificationController::class   , 'show'                ])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}' ,[ VerificationController::class   , 'verify'              ])->name('verification.verify');
    Route::post('email/resend'            ,[ VerificationController::class   , 'resend'              ])->name('verification.resend');
});

Route::group([

    'prefix'     => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'isActiveLocale']], function() {

    Route::prefix('backend')->group(function (){
        Route::group(['middleware' => ['auth:admin', 'verified:backend.verification.notice']], function (){
            Route::post('/maintain', function (){
                Artisan::call(app()->isDownForMaintenance() ? 'up' : 'down');
                return redirect()->route('dashboard');
            })->name('maintain')->middleware('ableTo:full_management_maintenance');

            Route::get('/'                                           , [DashboardController::class, 'index'                 ])->name('dashboard');

            Route::get('/dashboard'                                  , [DashboardController::class, 'index'                 ])->name('dashboard');

            Route::group(['middleware' => 'ableTo:full_management_translation'], function (){
                Route::get('/setting/translation'                    , [TranslationController::class, 'index'               ])->name('setting.translation');
                Route::get('/setting/translation/{locale?}/{group?}' , [TranslationController::class, 'index'               ])->name('setting.translation');
                Route::post('/setting/translation'                   , [TranslationController::class, 'save'                ])->name('setting.translation.save');
                Route::delete('/setting/translation'                 , [TranslationController::class, 'delete'              ])->name('setting.translation.delete');
                Route::post('/setting/translation/sync'              , [TranslationController::class, 'sync'                ])->name('setting.translation.sync');
            });

            Route::group(['middleware' => 'ableTo:full_management_country'], function (){
                Route::get('/setting/country'                        , [CountryController::class, 'index'                   ])->name('setting.country');
                Route::post('/setting/country'                       , [CountryController::class, 'countries'               ])->name('setting.country');
                Route::put('/setting/country'                        , [CountryController::class, 'update'                  ])->name('setting.country.update');
            });

            Route::group(['middleware' => 'ableTo:full_management_language'], function (){
                Route::get('/setting/language'                       , [LanguageController::class, 'index'                  ])->name('setting.language');
                Route::post('/setting/language'                      , [LanguageController::class, 'languages'              ])->name('setting.language');
                Route::put('/setting/language'                       , [LanguageController::class, 'update'                 ])->name('setting.language.update');
            });

            Route::group(['middleware' => 'ableTo:full_management_currency'], function (){
                Route::get('/setting/currency'                       , [CurrencyController::class, 'index'                   ])->name('setting.currency');
                Route::post('/setting/currency'                      , [CurrencyController::class, 'currencies'              ])->name('setting.currency');
                Route::put('/setting/currency'                       , [CurrencyController::class, 'update'                  ])->name('setting.currency.update');
            });

            Route::group(['middleware' => 'ableTo:full_management_slider'], function (){
                Route::get('/setting/slider'                         , [SliderController::class, 'index'                   ])->name('setting.slider');
                Route::post('/setting/slider-listing'                , [SliderController::class, 'listing'                 ])->name('setting.slider.listing');
                Route::post('/setting/slider'                        , [SliderController::class, 'store'                   ])->name('setting.slider.store');
            });

            Route::group(['middleware' => 'ableTo:full_management_backup'], function (){
                Route::get('/setting/backup'                         , [BackupController::class, 'index'                     ])->name('setting.backup');
                Route::post('/setting/backup'                        , [BackupController::class, 'backup'                    ])->name('setting.backup');
                Route::get('/setting/backup/progress/{id}'           , [BackupController::class, 'checkBus'                  ])->name('setting.backup.progress');
                Route::get('/setting/backup/download/{name}'         , [BackupController::class, 'download'                  ])->name('setting.backup.download');
                Route::delete('/setting/backup/{name}'               , [BackupController::class, 'destroy'                   ])->name('setting.backup.destroy');
            });

            Route::group(['middleware' => 'ableTo:full_management_general'], function (){
                Route::get('/setting/general'                        , [SettingController::class, 'index'                    ])->name('setting.general');
                Route::post('/setting/general'                       , [SettingController::class, 'save'                     ])->name('setting.general.save');
            });

            Route::group(['middleware' => 'ableTo:full_management_menus'], function (){
                Route::get('/setting/menus'                          , [MenuBuilderController::class, 'index'                ])->name('setting.menus');
                Route::post('/setting/menus'                         , [MenuBuilderController::class, 'sync'                 ])->name('setting.sync');
                Route::post('/setting/menus/order'                   , [MenuBuilderController::class, 'order'                ])->name('setting.order');
            });

            Route::resource('/coupons'                             , CouponController::class);
            Route::resource('/commissions'                         , CommissionController::class)->only('index');
            Route::resource('/payouts'                             , PayoutController::class)->except( 'show');
            Route::resource('/role'                                , RoleController::class)->except('show');

            Route::resource('/admin'                               , AdminController::class);
            Route::resource('/marketers'                           , MarketerController::class)->only('index', 'update', 'destroy', 'show');
            Route::get('/profile'                                    , [AdminController::class, 'showProfile'])->name('admin.profile');
            Route::put('/profile'                                    , [AdminController::class, 'updateProfile'])->name('admin.updateProfile');

            Route::resource('/brand'                               , BrandController::class)->except('show');
            Route::get('/brand-trash'                                , [BrandController::class, 'trash'                      ])->name('brand.trash');
            Route::delete('/brand-delete-bulk'                       , [BrandController::class, 'deleteBulk'                 ])->name('brand.delete-bulk');
            Route::post('/brand-restore-bulk'                        , [BrandController::class, 'RestoreBulk'                ])->name('brand.restore-bulk');
            Route::delete('/brand-force-delete-bulk'                 , [BrandController::class, 'forceDeleteBulk'            ])->name('brand.force-delete-bulk');
            Route::delete('/brand-force-delete/{brand}'              , [BrandController::class, 'forceDelete'                ])->name('brand.force-delete');
            Route::post('/brand-restore/{brand}'                     , [BrandController::class, 'restore'                    ])->name('brand.restore');

            Route::resource('/category'                            , CategoryController::class)->except('show');
            Route::get('/category-trash'                             , [CategoryController::class, 'trash'                   ])->name('category.trash');
            Route::delete('/category-delete-bulk'                    , [CategoryController::class, 'deleteBulk'              ])->name('category.delete-bulk');
            Route::post('/category-restore-bulk'                     , [CategoryController::class, 'RestoreBulk'             ])->name('category.restore-bulk');
            Route::delete('/category-force-delete-bulk'              , [CategoryController::class, 'forceDeleteBulk'         ])->name('category.force-delete-bulk');
            Route::delete('/category-force-delete/{category}'        , [CategoryController::class, 'forceDelete'             ])->name('category.force-delete');
            Route::post('/category-restore/{category}'               , [CategoryController::class, 'restore'                 ])->name('category.restore');

            Route::resource('/tag'                                 , TagController::class)->except('show');
            Route::delete('/tag-delete-bulk'                         , [TagController::class, 'deleteBulk'])->name('tag.delete-bulk');

            Route::resource('/attributes'                          , AttributeController::class)->except('show');
            Route::get('/attributes-trash'                           , [AttributeController::class, 'trash'                   ])->name('attributes.trash');
            Route::delete('/attributes-delete-bulk'                  , [AttributeController::class, 'deleteBulk'              ])->name('attributes.delete-bulk');
            Route::post('/attributes-restore-bulk'                   , [AttributeController::class, 'RestoreBulk'             ])->name('attributes.restore-bulk');
            Route::delete('/attributes-force-delete-bulk'            , [AttributeController::class, 'forceDeleteBulk'         ])->name('attributes.force-delete-bulk');
            Route::delete('/attributes-force-delete/{attribute}'     , [AttributeController::class, 'forceDelete'             ])->name('attributes.force-delete');
            Route::post('/attributes-restore/{attribute}'            , [AttributeController::class, 'restore'                 ])->name('attributes.restore');

            Route::resource('/attribute-options'                     , AttributeOptionController::class)->except('show');
            Route::get('/attribute-options-trash'                      , [AttributeOptionController::class, 'trash'           ])->name('attribute-options.trash');
            Route::delete('/attribute-options-delete-bulk'             , [AttributeOptionController::class, 'deleteBulk'      ])->name('attribute-options.delete-bulk');
            Route::post('/attribute-options-restore-bulk'              , [AttributeOptionController::class, 'RestoreBulk'     ])->name('attribute-options.restore-bulk');
            Route::delete('/attribute-options-force-delete-bulk'       , [AttributeOptionController::class, 'forceDeleteBulk' ])->name('attribute-options.force-delete-bulk');
            Route::delete('/attribute-options-force-delete/{attribute}', [AttributeOptionController::class, 'forceDelete'     ])->name('attribute-options.force-delete');
            Route::post('/attribute-options-restore/{attribute}'       , [AttributeOptionController::class, 'restore'         ])->name('attribute-options.restore');

            Route::resource('/product-setup'                         , ProductSetupController::class)->only('create', 'store');
            Route::resource('/products'                              , ProductController::class)->except('create', 'store', 'edit', 'update');
            Route::post('/product-variant/{product}'                   , [ProductController::class, 'addProductVariant'       ])->name('products.store.variant');
            Route::put('/product-base/{product}'                       , [ProductController::class, 'updateBase'              ])->name('products.update.base');
            Route::put('/product-description/{product}'                , [ProductController::class, 'updateDescription'       ])->name('products.update.description');
            Route::put('/product-meta/{product}'                       , [ProductController::class, 'updateMeta'              ])->name('products.update.meta');
            Route::put('/product-price/{product}'                      , [ProductController::class, 'updatePrice'             ])->name('products.update.price');
            Route::put('/product-tax/{product}'                        , [ProductController::class, 'updateTax'               ])->name('products.update.tax');
            Route::put('/product-videos/{product}'                     , [ProductController::class, 'updateVideos'            ])->name('products.update.videos');
            Route::put('/product-custom-price/{product}'               , [ProductController::class, 'updateCustomPrice'       ])->name('products.update.custom-price');
            Route::put('/product-comparison-table/{product}'           , [ProductController::class, 'updateComparisonTable'   ])->name('products.update.comparison-table');
            Route::put('/product-variant/{product}'                    , [ProductController::class, 'updateProductVariant'    ])->name('products.update.variant');
            Route::post('/product-images/{product}'                    , [ImageController::class  , 'index'                   ])->name('products.listing.images');
            Route::put('/images/status'                                , [ImageController::class  , 'updateStatus'            ])->name('images.update.status');
            Route::put('/images/order'                                 , [ImageController::class  , 'updateOrder'             ])->name('images.update.order');
            Route::put('/images/title'                                 , [ImageController::class  , 'updateTitle'             ])->name('images.update.title');
            Route::post('/images'                                      , [ImageController::class  , 'store'                   ])->name('images.update.upload');
            Route::delete('/images'                                    , [ImageController::class  , 'destroy'                 ])->name('products.delete.image');
            Route::get('/product-trash'                                , [ProductController::class, 'trash'                   ])->name('products.trash');
            Route::delete('/product-delete-bulk'                       , [ProductController::class, 'deleteBulk'              ])->name('products.delete-bulk');
            Route::post('/product-restore-bulk'                        , [ProductController::class, 'RestoreBulk'             ])->name('products.restore-bulk');
            Route::delete('/product-force-delete-bulk'                 , [ProductController::class, 'forceDeleteBulk'         ])->name('products.force-delete-bulk');
            Route::delete('/product-force-delete/{product}'            , [ProductController::class, 'forceDelete'             ])->name('products.force-delete');
            Route::delete('/product-variant-delete/{product}'          , [ProductController::class, 'deleteProductVariant'    ])->name('products.delete.variant');
            Route::post('/product-restore/{product}'                   , [ProductController::class, 'restore'                 ])->name('products.restore');
            Route::resource('/tax'                                   , TaxController::class)->only('index', 'store');
            Route::resource('/reviews'                               , ReviewController::class)->only('index', 'update','destroy');
            Route::resource('/users'                                 , UserController::class)->only('index', 'destroy');
            Route::resource('/vendors'                               , VendorController::class)->only('index', 'update', 'destroy');
            Route::resource('/messages'                              , MessagesController::class)->only('index', 'destroy');
            Route::resource('/flash-sale'                            , FlashSaleController::class)->only('index', 'update');
            Route::resource('/promotions'                            , PromotionController::class);
            Route::resource('/carts'                                 , CartController::class);
            Route::resource('/orders'                                , OrderController::class)->only('index', 'show', 'update');
            Route::post('/product-items'                               , [ProductController::class, 'info'])->name('product.items');
            Route::post('/product-items-prices'                        , [ProductController::class, 'infoPrices'])->name('product.items.prices');


            Route::get('/notifications/read-all', function (){
                request()->user()->notifications->markAsRead();
                return redirect()->back();
            })->name('notification.read.all');

            Route::get('/notifications/{id}', function ($id){
                request()->user()->notifications->where('id', $id)->markAsRead();
                return redirect()->back();
            })->name('notification.read');
        });
    });
});

