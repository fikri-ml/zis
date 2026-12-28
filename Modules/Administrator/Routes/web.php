<?php

use Illuminate\Support\Facades\Route;
use Modules\Administrator\Controllers\Auth\AuthController;
use Modules\Administrator\Controllers\Menu\MenuController;
use Modules\Administrator\Controllers\Role\RoleController;
use Modules\Administrator\Controllers\User\UserController;

/*
|--------------------------------------------------------------------------
| Administrator Module Routes
|--------------------------------------------------------------------------
*/

Route::prefix('dns-admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::match(['get', 'post'], '/users/search', [UserController::class, 'index'])->name('admin.users.search');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Master Menus Management Routes
        Route::get('/menus', [MenuController::class, 'index'])->name('admin.menus.index');
        Route::match(['get', 'post'], '/menus/search', [MenuController::class, 'index'])->name('admin.menus.search');
        Route::post('/menus', [MenuController::class, 'store'])->name('admin.menus.store');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('admin.menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('admin.menus.destroy');

        // Role & Otorisasi Management Routes
        Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('admin.roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('admin.roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('admin.roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');

        // Master Jenis Dana (Fund Types) Routes
        Route::get('/fund-types', [\Modules\Administrator\Controllers\FundType\FundTypeController::class, 'index'])->name('admin.fund-types.index');
        Route::match(['get', 'post'], '/fund-types/search', [\Modules\Administrator\Controllers\FundType\FundTypeController::class, 'index'])->name('admin.fund-types.search');
        Route::post('/fund-types', [\Modules\Administrator\Controllers\FundType\FundTypeController::class, 'store'])->name('admin.fund-types.store');
        Route::put('/fund-types/{fundType}', [\Modules\Administrator\Controllers\FundType\FundTypeController::class, 'update'])->name('admin.fund-types.update');
        Route::delete('/fund-types/{fundType}', [\Modules\Administrator\Controllers\FundType\FundTypeController::class, 'destroy'])->name('admin.fund-types.destroy');

        // Master Kategori Dana (Fund Categories) Routes
        Route::get('/fund-categories', [\Modules\Administrator\Controllers\FundCategory\FundCategoryController::class, 'index'])->name('admin.fund-categories.index');
        Route::match(['get', 'post'], '/fund-categories/search', [\Modules\Administrator\Controllers\FundCategory\FundCategoryController::class, 'index'])->name('admin.fund-categories.search');
        Route::post('/fund-categories', [\Modules\Administrator\Controllers\FundCategory\FundCategoryController::class, 'store'])->name('admin.fund-categories.store');
        Route::put('/fund-categories/{fundCategory}', [\Modules\Administrator\Controllers\FundCategory\FundCategoryController::class, 'update'])->name('admin.fund-categories.update');
        Route::delete('/fund-categories/{fundCategory}', [\Modules\Administrator\Controllers\FundCategory\FundCategoryController::class, 'destroy'])->name('admin.fund-categories.destroy');

        // Master Kategori Konten (Content Categories) Routes
        Route::get('/content-categories', [\Modules\Administrator\Controllers\ContentCategory\ContentCategoryController::class, 'index'])->name('admin.content-categories.index');
        Route::match(['get', 'post'], '/content-categories/search', [\Modules\Administrator\Controllers\ContentCategory\ContentCategoryController::class, 'index'])->name('admin.content-categories.search');
        Route::post('/content-categories', [\Modules\Administrator\Controllers\ContentCategory\ContentCategoryController::class, 'store'])->name('admin.content-categories.store');
        Route::put('/content-categories/{contentCategory}', [\Modules\Administrator\Controllers\ContentCategory\ContentCategoryController::class, 'update'])->name('admin.content-categories.update');
        Route::delete('/content-categories/{contentCategory}', [\Modules\Administrator\Controllers\ContentCategory\ContentCategoryController::class, 'destroy'])->name('admin.content-categories.destroy');

        // Master Tipe Modul Konten (Content Types) Routes
        Route::post('/content-types', [\Modules\Administrator\Controllers\ContentType\ContentTypeController::class, 'store'])->name('admin.content-types.store');
        Route::put('/content-types/{contentType}', [\Modules\Administrator\Controllers\ContentType\ContentTypeController::class, 'update'])->name('admin.content-types.update');
        Route::delete('/content-types/{contentType}', [\Modules\Administrator\Controllers\ContentType\ContentTypeController::class, 'destroy'])->name('admin.content-types.destroy');

        // Sliders Routes
        Route::get('/sliders', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'index'])->name('admin.sliders.index');
        Route::match(['get', 'post'], '/sliders/search', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'index'])->name('admin.sliders.search');
        Route::post('/sliders', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'store'])->name('admin.sliders.store');
        Route::put('/sliders/{slider}', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'update'])->name('admin.sliders.update');
        Route::post('/sliders/{slider}', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'update'])->name('admin.sliders.update.post');
        Route::delete('/sliders/{slider}', [\Modules\Administrator\Controllers\Slider\SliderController::class, 'destroy'])->name('admin.sliders.destroy');

        // Qurban Packages Routes
        Route::get('/qurban-packages', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'index'])->name('admin.qurban-packages.index');
        Route::match(['get', 'post'], '/qurban-packages/search', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'index'])->name('admin.qurban-packages.search');
        Route::post('/qurban-packages', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'store'])->name('admin.qurban-packages.store');
        Route::put('/qurban-packages/{qurbanPackage}', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'update'])->name('admin.qurban-packages.update');
        Route::post('/qurban-packages/{qurbanPackage}', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'update'])->name('admin.qurban-packages.update.post');
        Route::delete('/qurban-packages/{qurbanPackage}', [\Modules\Administrator\Controllers\QurbanPackage\QurbanPackageController::class, 'destroy'])->name('admin.qurban-packages.destroy');

        // Articles Routes
        Route::get('/articles', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'index'])->name('admin.articles.index');
        Route::match(['get', 'post'], '/articles/search', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'index'])->name('admin.articles.search');
        Route::post('/articles', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'store'])->name('admin.articles.store');
        Route::post('/articles/upload-editor-image', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'uploadEditorImage'])->name('admin.articles.upload-editor-image');
        Route::put('/articles/{article}', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'update'])->name('admin.articles.update');
        Route::post('/articles/{article}', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'update'])->name('admin.articles.update.post');
        Route::delete('/articles/{article}', [\Modules\Administrator\Controllers\Article\ArticleController::class, 'destroy'])->name('admin.articles.destroy');

        // FAQ (Tanya Jawab) Routes
        Route::get('/faqs', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'index'])->name('admin.faqs.index');
        Route::match(['get', 'post'], '/faqs/search', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'index'])->name('admin.faqs.search');
        Route::post('/faqs', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'store'])->name('admin.faqs.store');
        Route::put('/faqs/{faq}', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'update'])->name('admin.faqs.update');
        Route::post('/faqs/{faq}', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'update'])->name('admin.faqs.update.post');
        Route::delete('/faqs/{faq}', [\Modules\Administrator\Controllers\Faq\FaqController::class, 'destroy'])->name('admin.faqs.destroy');

        // Payment Gateway & Routing Routes
        Route::get('/payments', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'index'])->name('admin.payments.index');
        Route::post('/payments/banks', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'storeBank'])->name('admin.payments.banks.store');
        Route::put('/payments/banks/{bank}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateBank'])->name('admin.payments.banks.update');
        Route::post('/payments/banks/{bank}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateBank'])->name('admin.payments.banks.update.post');
        Route::delete('/payments/banks/{bank}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'destroyBank'])->name('admin.payments.banks.destroy');
        Route::put('/payments/providers/{provider}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateProvider'])->name('admin.payments.providers.update');
        Route::post('/payments/providers/{provider}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateProvider'])->name('admin.payments.providers.update.post');
        Route::post('/payments/methods', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'storeMethod'])->name('admin.payments.methods.store');
        Route::put('/payments/methods/{method}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateMethod'])->name('admin.payments.methods.update');
        Route::post('/payments/methods/{method}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateMethod'])->name('admin.payments.methods.update.post');
        Route::delete('/payments/methods/{method}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'destroyMethod'])->name('admin.payments.methods.destroy');
        Route::post('/payments/categories', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'storeCategory'])->name('admin.payments.categories.store');
        Route::put('/payments/categories/{category}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'updateCategory'])->name('admin.payments.categories.update');
        Route::delete('/payments/categories/{category}', [\Modules\Administrator\Controllers\Payment\PaymentController::class, 'destroyCategory'])->name('admin.payments.categories.destroy');

        // Notification Messages (WhatsApp & Email) Routes
        Route::get('/notifications', [\Modules\Administrator\Controllers\Notification\NotificationTemplateController::class, 'index'])->name('admin.notifications.index');
        Route::match(['get', 'post'], '/notifications/search', [\Modules\Administrator\Controllers\Notification\NotificationTemplateController::class, 'index'])->name('admin.notifications.search');
        Route::put('/notifications/{template}', [\Modules\Administrator\Controllers\Notification\NotificationTemplateController::class, 'update'])->name('admin.notifications.update');
        Route::post('/notifications/{template}/toggle', [\Modules\Administrator\Controllers\Notification\NotificationTemplateController::class, 'toggleChannel'])->name('admin.notifications.toggle');
        Route::post('/notifications/{template}/test-send', [\Modules\Administrator\Controllers\Notification\NotificationTemplateController::class, 'testSend'])->name('admin.notifications.test-send');

        // Web Settings (Email, WhatsApp, Site, Color, etc.) Routes
        Route::get('/web-settings', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'index'])->name('admin.web-settings.index');
        Route::put('/web-settings/email', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateEmail'])->name('admin.web-settings.email.update');
        Route::post('/web-settings/email/test-send', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'sendTestEmail'])->name('admin.web-settings.email.test-send');
        Route::put('/web-settings/whatsapp', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateWhatsapp'])->name('admin.web-settings.whatsapp.update');
        Route::post('/web-settings/whatsapp/test-send', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'sendTestWhatsapp'])->name('admin.web-settings.whatsapp.test-send');
        Route::post('/web-settings/whatsapp/qr', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'getWhatsappQr'])->name('admin.web-settings.whatsapp.qr');
        Route::post('/web-settings/whatsapp/status', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'getWhatsappStatus'])->name('admin.web-settings.whatsapp.status');
        Route::post('/web-settings/whatsapp/disconnect', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'disconnectWhatsapp'])->name('admin.web-settings.whatsapp.disconnect');
        Route::put('/web-settings/site', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateSite'])->name('admin.web-settings.site.update');
        Route::put('/web-settings/color', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateColor'])->name('admin.web-settings.color.update');
        Route::put('/web-settings/google', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateGoogle'])->name('admin.web-settings.google.update');
        Route::put('/web-settings/gtm', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateGtm'])->name('admin.web-settings.gtm.update');
        Route::put('/web-settings/meta', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateMeta'])->name('admin.web-settings.meta.update');
        Route::put('/web-settings/tiktok', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateTiktok'])->name('admin.web-settings.tiktok.update');

        // Backward compatibility routes for legacy email-settings & direct endpoints
        Route::get('/email-settings', fn() => redirect()->route('admin.web-settings.index', request()->query()))->name('admin.email-settings.index');
        Route::put('/email-settings', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateEmail'])->name('admin.email-settings.update');
        Route::post('/email-settings/test-send', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'sendTestEmail'])->name('admin.email-settings.test-send');
        Route::put('/whatsapp-settings', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateWhatsapp'])->name('admin.whatsapp-settings.update');
        Route::post('/whatsapp-settings/test-send', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'sendTestWhatsapp'])->name('admin.whatsapp-settings.test-send');
        Route::post('/whatsapp-settings/qr', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'getWhatsappQr'])->name('admin.whatsapp-settings.qr');
        Route::post('/whatsapp-settings/status', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'getWhatsappStatus'])->name('admin.whatsapp-settings.status');
        Route::post('/whatsapp-settings/disconnect', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'disconnectWhatsapp'])->name('admin.whatsapp-settings.disconnect');
        Route::put('/site-settings', [\Modules\Administrator\Controllers\WebSetting\WebSettingController::class, 'updateSite'])->name('admin.site-settings.update');

        // Organization Profile & Legal Settings Routes
        Route::get('/organization/settings', fn() => redirect()->route('admin.settings'));
        Route::get('/settings', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'index'])->name('admin.settings');
        Route::match(['put', 'post'], '/settings/profile', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'updateProfile'])->name('admin.settings.profile');
        Route::match(['put', 'post'], '/settings/legal', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'updateLegal'])->name('admin.settings.legal');
        Route::match(['put', 'post'], '/settings/contact', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'updateContact'])->name('admin.settings.contact');
        Route::match(['put', 'post'], '/settings/officials', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'updateOfficials'])->name('admin.settings.officials');
        Route::match(['put', 'post'], '/settings/policies', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'updatePolicies'])->name('admin.settings.policies');
        Route::post('/settings/officials/member', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'saveOfficialMember'])->name('admin.settings.officials.member.save');
        Route::delete('/settings/officials/member/{id}', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'deleteOfficialMember'])->name('admin.settings.officials.member.delete');
        Route::match(['put', 'post'], '/settings', [\Modules\Administrator\Controllers\Organization\OrganizationSettingController::class, 'update'])->name('admin.settings.update');
        // User Profile & Account Settings Routes
        Route::get('/profile', [\Modules\Administrator\Controllers\Profile\ProfileController::class, 'index'])->name('admin.profile.index');
        Route::match(['put', 'post'], '/profile', [\Modules\Administrator\Controllers\Profile\ProfileController::class, 'update'])->name('admin.profile.update');
        Route::put('/profile/password', [\Modules\Administrator\Controllers\Profile\ProfileController::class, 'updatePassword'])->name('admin.profile.password');
    });
});

