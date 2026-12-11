<?php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\OrganizationAccessController;
use App\Http\Controllers\Admin\MockAdapterController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AIContentController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\Marketplace\ProductController as AdminProductController;
use App\Http\Controllers\Admin\Marketplace\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\Marketplace\VendorController as AdminVendorController;
use App\Http\Controllers\Admin\Marketplace\FinanceController as AdminFinanceController;
use App\Http\Controllers\Vendor\WalletController as VendorWalletController;
use App\Http\Controllers\Admin\Marketplace\CategoryController as AdminCategoryController;
use App\Http\Controllers\Shop\ArticleController as ShopArticleController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\HomeController as ShopHomeController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProductReviewController as CustomerProductReviewController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\WishlistController as CustomerWishlistController;
use App\Http\Controllers\Admin\Discounts\DiscountController as AdminDiscountController;
use App\Http\Controllers\Admin\Notifications\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\Reports\ReportController as AdminReportController;
use App\Http\Controllers\Admin\Reviews\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\Production\WorkshopController as AdminWorkshopController;
use App\Http\Controllers\Admin\Production\ProductionOrderController as AdminProductionOrderController;
use App\Http\Controllers\Admin\Production\RepairOrderController as AdminRepairOrderController;
use App\Http\Controllers\Admin\Production\QcController as AdminQcController;
use App\Http\Controllers\Admin\Origin\CertificateController as AdminOriginCertificateController;
use App\Http\Controllers\Admin\Origin\OwnershipController as AdminOriginOwnershipController;
use App\Http\Controllers\Admin\Origin\TransferController as AdminOriginTransferController;
use App\Http\Controllers\Admin\LostStolen\IncidentReportController as AdminLostStolenReportController;
use App\Http\Controllers\Admin\LostStolen\AttachmentController as AdminLostStolenAttachmentController;
use App\Http\Controllers\Admin\LostStolen\ReviewController as AdminLostStolenReviewController;
use App\Http\Controllers\Admin\LostStolen\IncidentReportController as AdminLostStolenDashboardController;
use App\Http\Controllers\Customer\LostStolen\IncidentReportController as CustomerLostStolenReportController;
use App\Http\Controllers\Customer\CertificateController as CustomerCertificateController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/',[DashboardController::class,'home'])->name('home');
Route::get('/blog',[ShopArticleController::class,'index'])->name('blog.index');
Route::get('/blog/{article:slug}',[ShopArticleController::class,'show'])->name('blog.show');
Route::get('/services',[PublicPageController::class,'services'])->name('pages.services');
Route::get('/custom-order',[PublicPageController::class,'customOrder'])->name('pages.custom-order');
Route::get('/about',[PublicPageController::class,'about'])->name('pages.about');
Route::get('/contact',[PublicPageController::class,'contact'])->name('pages.contact');
Route::post('/contact',[PublicPageController::class,'contactStore'])->name('pages.contact.store');
Route::get('/certificate/lookup',[PublicPageController::class,'certificateLookup'])->name('certificates.lookup');
Route::post('/certificate/lookup',[PublicPageController::class,'certificateLookupSearch'])->name('certificates.lookup.search')->middleware('throttle:10,1');
Route::get('/tracking',fn()=>view('pages.tracking'))->name('tracking.index');
Route::get('/repair-request',[PublicPageController::class,'repairRequest'])->name('pages.repair.request');
Route::post('/repair-request',[PublicPageController::class,'repairStore'])->name('pages.repair.store');
Route::get('/production-request',[PublicPageController::class,'productionRequest'])->name('pages.production.request');
Route::post('/production-request',[PublicPageController::class,'productionStore'])->name('pages.production.store');

Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.post')->middleware('throttle:login');
Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register'])->name('register.post')->middleware('throttle:register');
Route::post('/logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::prefix('admin')->name('admin.')->middleware('role:super-admin,store-manager')->group(function(){
        Route::resource('roles',RoleController::class)->except(['show']);
        Route::get('permissions',[PermissionController::class,'index'])->name('permissions.index');
        Route::post('permissions',[PermissionController::class,'store'])->name('permissions.store');
        Route::get('users',[UserController::class,'index'])->name('users.index');
        Route::get('users/create',[UserController::class,'create'])->name('users.create');
        Route::post('users',[UserController::class,'store'])->name('users.store');
        Route::get('users/{user}',[UserController::class,'show'])->name('users.show');
        Route::get('users/{user}/edit',[UserController::class,'edit'])->name('users.edit');
        Route::put('users/{user}',[UserController::class,'update'])->name('users.update');
        Route::delete('users/{user}',[UserController::class,'destroy'])->name('users.destroy');
        Route::get('settings',[SettingController::class,'index'])->name('settings.index');
        Route::post('settings',[SettingController::class,'update'])->name('settings.update');
        Route::resource('articles',AdminArticleController::class)->except(['show']);

        // Organizations (Organization Integrations - Mock Adapter)
        // Organization section-based access (must be declared before resource binding)
        Route::get('organizations/access', [OrganizationAccessController::class, 'index'])->name('organizations.access.index');
        Route::post('organizations/{organization}/access', [OrganizationAccessController::class, 'update'])->name('organizations.access.update');

        Route::resource('organizations', OrganizationController::class);
        Route::post('organizations/{organization}/attach-user', [OrganizationController::class, 'attachUser'])->name('organizations.attachUser');
        Route::delete('organizations/{organization}/users/{user}', [OrganizationController::class, 'detachUser'])->name('organizations.detachUser');

        // Mock Adapter (شبیه‌سازی ارتباط با API‌های خارجی - فقط Mock)
        Route::get('mock-adapter', [MockAdapterController::class, 'index'])->name('mock-adapter.index');
        Route::post('mock-adapter/test', [MockAdapterController::class, 'test'])->name('mock-adapter.test')->middleware('throttle:mock-adapter');
        Route::get('mock-adapter/logs', [MockAdapterController::class, 'logs'])->name('mock-adapter.logs');

        // AI Content Generation (تولید محتوای با AI - فقط Mock)
        Route::get('ai-content', [AIContentController::class, 'index'])->name('ai-content.index');
        Route::post('ai-content/generate', [AIContentController::class, 'generate'])->name('ai-content.generate');
        Route::get('ai-content/logs', [AIContentController::class, 'logs'])->name('ai-content.logs');
        Route::delete('ai-content/logs/{log}', [AIContentController::class, 'destroyLog'])->name('ai-content.logs.destroy');

        // Slider Management (مدیریت اسلایدر سایت)
        Route::resource('sliders', SliderController::class);
    });
});

Route::get('/shop/categories',[ShopProductController::class,'categories'])->name('shop.categories.index');
Route::get('/shop',[ShopProductController::class,'index'])->name('shop.index');
Route::get('/shop/{product:slug}',[ShopProductController::class,'show'])->name('shop.show');

Route::middleware('auth')->group(function(){
    Route::get('/cart',[CartController::class,'index'])->name('cart.index');
    Route::post('/cart',[CartController::class,'store'])->name('cart.store');
    Route::patch('/cart/item/{item}',[CartController::class,'update'])->name('cart.update');
    Route::delete('/cart/item/{item}',[CartController::class,'destroy'])->name('cart.destroy');
    Route::post('/order',[OrderController::class,'store'])->name('order.store');
    Route::get('/order/{order}',[OrderController::class,'show'])->name('order.show');
});

Route::prefix('admin/marketplace')->name('marketplace.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::resource('products',AdminProductController::class);
    Route::resource('orders',AdminOrderController::class)->only(['index','show','update']);
    Route::resource('vendors',AdminVendorController::class)->except(['show']);
    Route::resource('categories',AdminCategoryController::class)->except(['show']);
    Route::prefix('finance')->name('finance.')->middleware('role:super-admin')->group(function(){
        Route::get('/',[AdminFinanceController::class,'index'])->name('index');
        Route::put('/commission',[AdminFinanceController::class,'updateCommission'])->name('commission.update');
        Route::get('/withdrawals',[AdminFinanceController::class,'withdrawals'])->name('withdrawals');
        Route::patch('/withdrawals/{vendorWithdrawal}',[AdminFinanceController::class,'updateWithdrawal'])->name('withdrawals.update');
    });
});

Route::middleware(['auth','role:vendor,maker,repairer'])->prefix('vendor')->name('vendor.')->group(function(){
    Route::get('/wallet',[VendorWalletController::class,'index'])->name('wallet');
    Route::post('/wallet/withdrawals',[VendorWalletController::class,'requestWithdrawal'])->name('wallet.withdrawals.store');
});

Route::middleware('auth')->prefix('customer')->name('customer.')->group(function(){
    Route::get('/dashboard',[CustomerDashboardController::class,'index'])->name('dashboard');
    Route::get('/profile',[CustomerProfileController::class,'index'])->name('profile');
    Route::post('/profile',[CustomerProfileController::class,'update'])->name('profile.update');
    Route::post('/profile/password',[CustomerProfileController::class,'changePassword'])->name('profile.password');
    Route::post('/profile/address',[CustomerProfileController::class,'addressStore'])->name('address.store');
    Route::delete('/profile/address/{address}',[CustomerProfileController::class,'addressDestroy'])->name('address.destroy');
    Route::get('/orders',[CustomerOrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{order}',[CustomerOrderController::class,'show'])->name('orders.show');
    Route::get('/wishlist',[CustomerWishlistController::class,'index'])->name('wishlist.index');
    Route::post('/wishlist',[CustomerWishlistController::class,'store'])->name('wishlist.store');
    Route::delete('/wishlist/{item}',[CustomerWishlistController::class,'destroy'])->name('wishlist.destroy');

    Route::get('/notifications',[CustomerNotificationController::class,'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read',[CustomerNotificationController::class,'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',[CustomerNotificationController::class,'markAllRead'])->name('notifications.read-all');
    Route::get('/notifications/count',[CustomerNotificationController::class,'unreadCount'])->name('notifications.count');

    Route::get('/repair-request',[CustomerOrderController::class,'repairRequest'])->name('repair.request');
    Route::post('/repair-request',[CustomerOrderController::class,'repairStore'])->name('repair.store');
    Route::get('/repair-requests',[CustomerOrderController::class,'repairRequestsIndex'])->name('repair.requests.index');

});

Route::middleware('auth')->group(function(){
    Route::post('/shop/{product:slug}/review',[CustomerProductReviewController::class,'store'])->name('review.store');
    Route::get('/shop/{product:slug}/reviews',[CustomerProductReviewController::class,'index'])->name('review.index');
});

Route::prefix('admin/contact')->name('admin.contact.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/',[AdminContactMessageController::class,'index'])->name('index');
    Route::patch('/{message}',[AdminContactMessageController::class,'update'])->name('update');
    Route::delete('/{message}',[AdminContactMessageController::class,'destroy'])->name('destroy');
});

Route::prefix('admin/notifications')->name('admin.notifications.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/',[AdminNotificationController::class,'index'])->name('index');
    Route::post('/',[AdminNotificationController::class,'store'])->name('store');
});

Route::prefix('admin/reviews')->name('admin.reviews.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/',[AdminReviewController::class,'index'])->name('index');
    Route::patch('/{review}',[AdminReviewController::class,'update'])->name('update');
    Route::delete('/{review}',[AdminReviewController::class,'destroy'])->name('destroy');
});

Route::prefix('admin/discounts')->name('admin.discounts.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/',[AdminDiscountController::class,'index'])->name('index');
    Route::post('/',[AdminDiscountController::class,'store'])->name('store');
    Route::patch('/{discount}',[AdminDiscountController::class,'update'])->name('update');
    Route::delete('/{discount}',[AdminDiscountController::class,'destroy'])->name('destroy');
});

Route::prefix('admin/production')->name('production.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::resource('workshops',AdminWorkshopController::class)->only(['index','store','update','destroy']);
    Route::resource('orders',AdminProductionOrderController::class)->only(['index','create','store','show','update']);
    Route::resource('repairs',AdminRepairOrderController::class)->only(['index','create','store','show','update']);
    Route::post('/qc',[AdminQcController::class,'store'])->name('qc.store');
    Route::patch('/qc/{qc}',[AdminQcController::class,'update'])->name('qc.update');
});

Route::prefix('admin/reports')->name('admin.reports.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/',[AdminReportController::class,'index'])->name('index');
    Route::get('/dashboard',[AdminReportController::class,'dashboard'])->name('dashboard');
    Route::get('/sales',[AdminReportController::class,'sales'])->name('sales');
    Route::get('/products',[AdminReportController::class,'products'])->name('products');
    Route::get('/customers',[AdminReportController::class,'customers'])->name('customers');
    Route::post('/',[AdminReportController::class,'store'])->name('store');
    Route::delete('/{report}',[AdminReportController::class,'destroy'])->name('destroy');
});

Route::prefix('admin/origin')->name('origin.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::resource('certificates',AdminOriginCertificateController::class)->only(['index','create','store','show']);
    Route::get('/certificates/{certificate}/pdf',[AdminOriginCertificateController::class,'pdf'])->name('certificates.pdf');
    Route::post('/certificates/{certificate}/ownership',[AdminOriginOwnershipController::class,'store'])->name('certificates.ownership.store');
    Route::post('/certificates/{certificate}/transfer',[AdminOriginTransferController::class,'store'])->name('certificates.transfer.store');
});

Route::middleware('auth')->prefix('customer/certificate')->name('customer.certificate.')->group(function(){
    Route::get('/{certificate}',[CustomerCertificateController::class,'show'])->name('show');
});

Route::prefix('admin/lost-stolen')->name('lost-stolen.')->middleware('role:super-admin,store-manager')->group(function(){
    Route::get('/dashboard',[AdminLostStolenDashboardController::class,'dashboard'])->name('dashboard');
    Route::resource('reports',AdminLostStolenReportController::class)
        ->except(['edit','update','destroy'])
        ->parameters(['reports'=>'incidentReport']);
    Route::post('/reports/{incidentReport}/do-review',[AdminLostStolenReportController::class,'review'])->name('reports.review');
    Route::post('/reports/{incidentReport}/found',[AdminLostStolenReportController::class,'markFound'])->name('reports.found');
    Route::post('/reports/{report}/attachments',[AdminLostStolenAttachmentController::class,'upload'])->name('reports.attachments.upload');
    Route::get('/reports/attachments/{attachment}/download',[AdminLostStolenAttachmentController::class,'download'])->name('reports.attachments.download');
    Route::delete('/reports/attachments/{attachment}',[AdminLostStolenAttachmentController::class,'destroy'])->name('reports.attachments.destroy');
});

Route::middleware('auth')->prefix('customer/lost-stolen')->name('customer.lost-stolen.')->group(function(){
    Route::get('/reports',[CustomerLostStolenReportController::class,'index'])->name('reports.index');
    Route::get('/reports/create',[CustomerLostStolenReportController::class,'create'])->name('reports.create');
    Route::post('/reports',[CustomerLostStolenReportController::class,'store'])->name('reports.store');
    Route::post('/reports/{incidentReport}/found',[CustomerLostStolenReportController::class,'markFound'])->name('reports.found');
    Route::get('/reports/{incidentReport}',[CustomerLostStolenReportController::class,'show'])->name('reports.show');
});
