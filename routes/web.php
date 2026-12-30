<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\Admin\ArticleController as ArticleAdminController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AttributeGroupController;
use App\Http\Controllers\Admin\BrandController as BrandAdminController;
use App\Http\Controllers\Admin\CategoryController as CategoryAdminController;
use App\Http\Controllers\Admin\CategoryArticleController;
use App\Http\Controllers\Admin\CategoryAttributeController;
use App\Http\Controllers\Admin\CompanyController as CompanyAdminController;
use App\Http\Controllers\Admin\ContactController as ContactAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as FaqAdminController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\LabelController;
use App\Http\Controllers\Admin\LabelGroupController;
use App\Http\Controllers\Admin\CategoryLabelController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\OrderController as OrderAdminController;
use App\Http\Controllers\Admin\SubscriptionController as SubscriptionAdminController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController as ProductAdminController;
use App\Http\Controllers\Admin\ProductLabelController;
use App\Http\Controllers\Admin\ReportController as ReportAdminController;
use App\Http\Controllers\Admin\SettingController as SettingAdminController;
use App\Http\Controllers\Admin\UserController as UserAdminController;
use App\Http\Controllers\Admin\CategoryScoringController;
use App\Http\Controllers\Admin\ProductScoringController;


use App\Http\Controllers\Admin\Product\ProductAffiliateController;
use App\Http\Controllers\Admin\Product\ProductFaqController;
use App\Http\Controllers\Admin\Product\ProductIngredientController;
use App\Http\Controllers\Admin\Product\ProductInstructionController;
use App\Http\Controllers\Admin\Product\ProductNutritionController;
use App\Http\Controllers\Admin\Product\ProductSafetyInstructionController;
use App\Http\Controllers\Admin\ProductManualController;

// ADV
use App\Http\Controllers\Admin\AdPackageController;
use App\Http\Controllers\Admin\AdPlacementController;
use App\Http\Controllers\Admin\AdPlacementRateController;
use App\Http\Controllers\Admin\CategoryAttributeController as AdminCategoryAttributeController;

// FRONTEND
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryDirectoryController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SetLocaleController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::put('/locale', [SetLocaleController::class, 'update'])->name('locale.update');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

Route::get('/compare/{slugs}', [CompareController::class, 'show'])->where('slugs', '[a-z0-9-]+(?:-vs-[a-z0-9-]+)*')->name('compare.show');

// Endpoint autocomplete untuk mengganti / menambah produk se-kategori di halaman compare
Route::get('/compare-search', [CompareController::class, 'search'])->name('compare.search');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs.index');
Route::get('/about', [PageController::class, 'about'])->name('about.index');
Route::get('/terms', [PageController::class, 'term'])->name('terms.index');
Route::get('/privacy', [PageController::class, 'policy'])->name('policy.index');
Route::get('/advertisement', [PageController::class, 'advertisement'])->name('advertisement.index');

Route::post('/like', [LikeController::class, 'store'])->name('like.store');
Route::post('/like/{type}/{id}', [LikeController::class, 'toggle'])->name('like.toggle');

// Halaman list semua notifikasi
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
// Tandai 1 dibaca
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
// Tandai semua dibaca
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
// Hapus 1 notifikasi
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Taruh di paling bawah agar tidak memblokir route statis di atasnya
Route::get('/{category}', [CategoryController::class, 'show'])
    ->where('category', '^(?!categories$|login$|register$|faqs$|about$|terms-and-conditions$|privacy-policy$|advertisement$|articles$|compare$|compare-search$|like$|notifications$|search$|dashboard$|locale$|contact$|product$).+')
    ->name('categories.show');

// Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // user
    Route::get('/users', [UserAdminController::class, 'index'])->name('admin.user.index');
    Route::patch('/user', [UserAdminController::class, 'update'])->name('admin.user.update');
    Route::delete('/user', [UserAdminController::class, 'destroy'])->name('admin.user.destroy');
    Route::post('/users/{user}/sync-roles', [UserAdminController::class, 'syncRoles']);
    Route::post('/users/{user}/sync-permissions', [UserAdminController::class, 'syncPermissions']);
    Route::delete('/users/bulk-delete', [UserAdminController::class, 'bulkDelete'])->name('admin.user.bulk-delete');
    Route::put('/admin/{user}/role', [UserAdminController::class, 'role'])->name('admin.role');
    Route::put('/users/{user}/update-roles', [UserAdminController::class, 'updateRoles'])->name('users.update-roles');

    // article
    Route::get('/articles', [ArticleAdminController::class, 'index'])->name('admin.article.index');
    Route::get('/article/create', [ArticleAdminController::class, 'create'])->name('admin.article.create');
    Route::post('/article/store', [ArticleAdminController::class, 'store'])->name('admin.article.store');
    Route::put('/article/update/{id}', [ArticleAdminController::class, 'update'])->name('admin.article.update');
    Route::delete('/article/delete/{id}', [ArticleAdminController::class, 'destroy'])->name('admin.article.destroy');
    Route::put('/articles/{article}/toggle', [ArticleAdminController::class, 'toggleActive'])->name('admin.article.toggle');
    Route::put('/articles/{article}/publish', [ArticleAdminController::class, 'togglePublish'])->name('admin.article.publish');
    Route::post('/articles/upload-image', [ArticleAdminController::class, 'uploadImage'])->name('articles.upload-image');

    // attribute
    Route::get('/attributes', [AttributeController::class, 'index'])->name('admin.attributes.index');
    Route::post('/attribute/create', [AttributeController::class, 'store'])->name('admin.attribute.create');
    Route::put('/attribute/update/{id}', [AttributeController::class, 'update'])->name('admin.attribute.update');
    Route::delete('/attribute/delete/{id}', [AttributeController::class, 'destroy'])->name('admin.attribute.destroy');
    Route::put('/attributes/{attribute}/compare', [AttributeController::class, 'toggleCompare'])->name('admin.attributes.compare');
    Route::put('/attributes/{attribute}/filter', [AttributeController::class, 'toggleFilter'])->name('admin.attributes.filter');
    Route::put('/attributes/{attribute}/toggle', [AttributeController::class, 'toggle'])->name('admin.attributes.toggle');
    Route::delete('/attributes/bulk-delete', [AttributeController::class, 'bulkDelete'])->name('admin.attributes.bulk-delete');

    // attribute group
    Route::get('/attribute-groups', [AttributeGroupController::class, 'index'])->name('admin.attribute-groups.index');
    Route::post('/attribute-group/create', [AttributeGroupController::class, 'store'])->name('admin.attribute-group.create');
    Route::put('/attribute-group/update/{id}', [AttributeGroupController::class, 'update'])->name('admin.attribute-group.update');
    Route::delete('/attribute-group/delete/{id}', [AttributeGroupController::class, 'destroy'])->name('admin.attribute-group.destroy');
    Route::put('/attribute-groups/{group}/toggle', [AttributeGroupController::class, 'toggle'])->name('admin.attribute-groups.toggle');
    Route::delete('/attribute-groups/bulk-delete', [AttributeGroupController::class, 'bulkDelete'])->name('admin.attribute-groups.bulk-delete');
    Route::patch('/attribute-groups/reorder', [AttributeGroupController::class, 'reorder'])->name('admin.attribute-groups.reorder');

    // brand
    Route::get('/brands', [BrandAdminController::class, 'index'])->name('admin.brands.index');
    Route::post('/brand/create', [BrandAdminController::class, 'store'])->name('admin.brand.create');
    Route::put('/brand/update/{id}', [BrandAdminController::class, 'update'])->name('admin.brand.update');
    Route::delete('/brand/delete/{id}', [BrandAdminController::class, 'destroy'])->name('admin.brand.destroy');
    Route::put('/brands/{brand}/toggle', [BrandAdminController::class, 'toggle'])->name('admin.brands.toggle');
    Route::delete('/brands/bulk-delete', [BrandAdminController::class, 'bulkDelete'])->name('admin.brands.bulk-delete');

    // category
    Route::get('/categories', [CategoryAdminController::class, 'index'])->name('admin.category.index');
    Route::post('/category/create', [CategoryAdminController::class, 'store'])->name('admin.category.create');
    Route::put('/category/update/{id}', [CategoryAdminController::class, 'update'])->name('admin.category.update');
    Route::delete('/category/delete/{id}', [CategoryAdminController::class, 'destroy'])->name('admin.category.destroy');
    Route::put('/categories/{category}/toggle', [CategoryAdminController::class, 'toggle'])->name('admin.categories.toggle');
    Route::delete('/categories/bulk-delete', [CategoryAdminController::class, 'bulkDelete'])->name('admin.categories.bulk-delete');

    // Category Scoring
    // Route::get('categories/{category}/index', [CategoryScoringController::class, 'index'])->name('admin.categories.scoring.index');
    Route::get('categories/{category}/scoring', [CategoryScoringController::class, 'edit'])->name('admin.categories.scoring.edit');

    Route::put('categories/{category}/scoring', [CategoryScoringController::class, 'update'])->name('admin.categories.scoring.update');


    // category article
    Route::get('/category-articles', [CategoryArticleController::class, 'index'])->name('admin.category-article.index');
    Route::post('/category-article/create', [CategoryArticleController::class, 'store'])->name('admin.category-article.create');
    Route::patch('/category-article/update/{id}', [CategoryArticleController::class, 'update'])->name('admin.category-article.update');
    Route::delete('/category-article/delete/{id}', [CategoryArticleController::class, 'destroy'])->name('admin.category-article.destroy');
    Route::put('/category-articles/{id}/toggle', [CategoryArticleController::class, 'toggle'])->name('admin.category-article.toggle');

    // category attribute
    Route::get('/category-attributes', [AdminCategoryAttributeController::class, 'index'])->name('admin.category-attributes.index');
    Route::get('/category-attribute/create', [CategoryAttributeController::class, 'create'])->name('admin.category-attribute.create');
    Route::post('/category-attribute/store', [CategoryAttributeController::class, 'store'])->name('admin.category-attribute.store');
    Route::put('/category-attribute/edit/{id}', [CategoryAttributeController::class, 'edit'])->name('admin.category-attribute.edit');
    Route::put('/category-attribute/update/{id}', [CategoryAttributeController::class, 'update'])->name('admin.category-attribute.update');
    Route::delete('/category-attribute/delete/{id}', [CategoryAttributeController::class, 'destroy'])->name('admin.category-attribute.destroy');
    Route::put('/category-attributes/{attribute}/require', [CategoryAttributeController::class, 'toggleRequire'])->name('admin.category-attributes.toggle-require');
    Route::put('/category-attributes/{attribute}/score', [CategoryAttributeController::class, 'toggleScore'])->name('admin.category-attributes.toggle-score');
    Route::delete('/category-attributes/bulk-delete', [CategoryAttributeController::class, 'bulkDelete'])->name('admin.category-attributes.bulk-delete');
    Route::patch('/category-attributes/move', [CategoryAttributeController::class, 'move'])->name('admin.category-attributes.move');
    Route::patch('/category-attributes/reorder', [CategoryAttributeController::class, 'reorder'])->name('admin.category-attributes.reorder');

    // category label
    Route::get('/category-labels', [CategoryLabelController::class, 'index'])->name('admin.category-labels.index');
    Route::get('/category-label/create', [CategoryLabelController::class, 'create'])->name('admin.category-label.create');
    Route::post('/category-label/store', [CategoryLabelController::class, 'store'])->name('admin.category-label.store');
    Route::put('/category-label/edit/{id}', [CategoryLabelController::class, 'edit'])->name('admin.category-label.edit');
    Route::put('/category-label/update/{id}', [CategoryLabelController::class, 'update'])->name('admin.category-label.update');
    Route::delete('/category-label/delete/{id}', [CategoryLabelController::class, 'destroy'])->name('admin.category-label.destroy');
    Route::put('/category-labels/{attribute}/require', [CategoryLabelController::class, 'require'])->name('admin.category-labels.toggle');
    Route::put('/category-labels/{attribute}/score', [CategoryLabelController::class, 'score'])->name('admin.category-labels.toggle');
    Route::delete('/category-labels/bulk-delete', [CategoryLabelController::class, 'bulkDelete'])->name('admin.category-labels.bulk-delete');

    // company
    Route::get('/companies', [CompanyAdminController::class, 'index'])->name('admin.companies.index');
    Route::post('/company/create', [CompanyAdminController::class, 'store'])->name('admin.companies.create');
    Route::put('/company/update/{id}', [CompanyAdminController::class, 'update'])->name('admin.company.update');
    Route::delete('/company/delete/{id}', [CompanyAdminController::class, 'destroy'])->name('admin.company.destroy');
    Route::put('/companies/{company}/toggle', [CompanyAdminController::class, 'toggle'])->name('admin.companies.toggle');
    Route::delete('/companies/bulk-delete', [CompanyAdminController::class, 'bulkDelete'])->name('admin.companies.bulk-delete');

    // faq
    Route::get('/faqs', [FaqAdminController::class, 'index'])->name('admin.faq.index');
    Route::post('/faq/create', [FaqAdminController::class, 'store'])->name('admin.faq.create');
    Route::patch('/faq/update/{id}', [FaqAdminController::class, 'update'])->name('admin.faq.update');
    Route::delete('/faq/delete/{id}', [FaqAdminController::class, 'destroy'])->name('admin.faq.destroy');
    Route::put('/faqs/{faq}/toggle', [FaqAdminController::class, 'toggle'])->name('admin.faq.toggle');
    Route::post('/faqs/order', [FaqAdminController::class, 'updateOrder'])->name('faqs.updateOrder');
    Route::delete('/faqs/bulk-delete', [FaqAdminController::class, 'bulkDelete'])->name('admin.faq.bulk-delete');

    // contact
    Route::get('/contacts', [ContactAdminController::class, 'index'])->name('admin.contact.index');
    Route::post('/contact/create', [ContactAdminController::class, 'store'])->name('admin.contact.create');
    Route::patch('/contact/update/{id}', [ContactAdminController::class, 'update'])->name('admin.contact.update');
    Route::delete('/contact/delete/{id}', [ContactAdminController::class, 'destroy'])->name('admin.contact.destroy');
    Route::delete('/contacts/bulk-delete', [ContactAdminController::class, 'bulkDelete'])->name('admin.contact.bulk-delete');

    // ingredient
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('admin.ingredients.index');
    Route::post('/ingredient/create', [IngredientController::class, 'store'])->name('admin.ingredients.create');
    Route::put('/ingredient/update/{id}', [IngredientController::class, 'update'])->name('admin.ingredient.update');
    Route::delete('/ingredient/delete/{id}', [IngredientController::class, 'destroy'])->name('admin.ingredient.destroy');
    Route::put('/ingredients/{ingredient}/toggle', [IngredientController::class, 'toggle'])->name('admin.ingredients.toggle');
    Route::delete('/ingredient/bulk-delete', [IngredientController::class, 'bulkDelete'])->name('admin.ingredients.bulk-delete');

    // label
    Route::resource('labels', LabelController::class)->except(['show']);
    Route::get('/labels', [LabelController::class, 'index'])->name('admin.labels.index');
    Route::post('/label/create', [LabelController::class, 'store'])->name('admin.label.create');
    Route::put('/label/update/{id}', [LabelController::class, 'update'])->name('admin.label.update');
    Route::delete('/label/delete/{id}', [LabelController::class, 'destroy'])->name('admin.label.destroy');
    Route::put('/labels/{label}/toggle', [LabelController::class, 'toggle'])->name('admin.labels.toggle');
    Route::delete('/labels/bulk-delete', [LabelController::class, 'bulkDelete'])->name('admin.labels.bulk-delete');

    // label group
    Route::get('/label-groups', [LabelGroupController::class, 'index'])->name('admin.label-groups.index');
    Route::post('/label-group/create', [LabelGroupController::class, 'store'])->name('admin.label-group.create');
    Route::put('/label-group/update/{id}', [LabelGroupController::class, 'update'])->name('admin.label-group.update');
    Route::delete('/label-group/delete/{id}', [LabelGroupController::class, 'destroy'])->name('admin.label-group.destroy');
    Route::put('/label-groups/{group}/toggle', [LabelGroupController::class, 'toggle'])->name('admin.label-groups.toggle');
    Route::delete('/label-groups/bulk-delete', [LabelGroupController::class, 'bulkDelete'])->name('admin.label-groups.bulk-delete');

    // product
    Route::get('/products', [ProductAdminController::class, 'index'])->name('admin.products.index');
    // 
    Route::prefix('/products')
        ->name('admin.products.')
        ->group(function () {

            // Route::get('/', [ProductAdminController::class, 'index'])->name('index');
            // Create draft
            Route::get('/create', [ProductAdminController::class, 'create'])->name('create');
            // Membuat draft
            Route::post('/', [ProductAdminController::class, 'store'])->name('store');

            // Save individual steps
            Route::post('{product}/basic-info', [ProductAdminController::class, 'storeBasicInfo'])->name('basic-info.store');

            Route::post('{product}/attributes', [ProductAdminController::class, 'storeAttributes'])->name('attributes.store');

            Route::post('{product}/variants', [ProductAdminController::class, 'storeVariants'])->name('variants.store');

            Route::post('{product}/media', [ProductAdminController::class, 'storeMedia'])->name('media.store');

            Route::post('{product}/additional', [ProductAdminController::class, 'storeAdditional'])->name('additional.store');

            // Publish
            Route::post('{product}/publish', [ProductAdminController::class, 'publish'])->name('publish');

            Route::get('/{product}/edit', [ProductAdminController::class, 'edit'])->name('edit');
        });

    Route::prefix('products/{product}')->name('products.')->group(function () {
        Route::post('affiliates', [ProductAffiliateController::class, 'store'])->name('affiliates.store');
        Route::put('affiliates/{affiliate}', [ProductAffiliateController::class, 'update'])->name('affiliates.update');
        Route::delete('affiliates/{affiliate}', [ProductAffiliateController::class, 'destroy'])->name('affiliates.destroy');

        Route::post('faqs', [ProductFaqController::class, 'store'])->name('faqs.store');
        Route::put('faqs/{faq}', [ProductFaqController::class, 'update'])->name('faqs.update');
        Route::delete('faqs/{faq}', [ProductFaqController::class, 'destroy'])->name('faqs.destroy');

        Route::post('instructions', [ProductInstructionController::class, 'store'])->name('instructions.store');
        Route::put('instructions/{instruction}', [ProductInstructionController::class, 'update'])->name('instructions.update');
        Route::delete('instructions/{instruction}', [ProductInstructionController::class, 'destroy'])->name('instructions.destroy');

        Route::post('ingredients', [ProductIngredientController::class, 'store'])->name('ingredients.store');
        Route::put('ingredients/{productIngredient}', [ProductIngredientController::class, 'update'])->name('ingredients.update');
        Route::delete('ingredients/{productIngredient}', [ProductIngredientController::class, 'destroy'])->name('ingredients.destroy');

        Route::post('nutritions', [ProductNutritionController::class, 'store'])->name('nutritions.store');
        Route::put('nutritions/{nutrition}', [ProductNutritionController::class, 'update'])->name('nutritions.update');
        Route::delete('nutritions/{nutrition}', [ProductNutritionController::class, 'destroy'])->name('nutritions.destroy');

        Route::post('safety-instructions', [ProductSafetyInstructionController::class, 'store'])->name('safety-instructions.store');
        Route::put('safety-instructions/{safetyInstruction}', [ProductSafetyInstructionController::class, 'update'])->name('safety-instructions.update');
        Route::delete('safety-instructions/{safetyInstruction}', [ProductSafetyInstructionController::class, 'destroy'])->name('safety-instructions.destroy');

        Route::get('labels', [ProductLabelController::class, 'index'])->name('labels.index');
        Route::post('labels', [ProductLabelController::class, 'store'])->name('labels.store');
        Route::put('labels/{label}', [ProductLabelController::class, 'update'])->name('labels.update');
        Route::delete('labels/{label}', [ProductLabelController::class, 'destroy'])->name('labels.destroy');
    });

    // Manual
    Route::post('/products/{product}/manuals', [ProductManualController::class, 'store'])
        ->name('products.manuals.store');
    Route::put('/products/{product}/manuals/{manual}', [ProductManualController::class, 'update'])
        ->name('products.manuals.update');
    Route::delete('/products/{product}/manuals/{manual}', [ProductManualController::class, 'destroy'])
        ->name('products.manuals.destroy');

    // Product Scoring
    Route::get(
        'products/{product}/scoring',
        [ProductScoringController::class, 'show']
    )->name('admin.products.scoring.show');

    Route::post(
        'products/{product}/scoring/recalculate',
        [ProductScoringController::class, 'recalculate']
    )->name('admin.products.scoring.recalculate');

    Route::put(
        'products/{product}/scoring/{attributeScore}',
        [ProductScoringController::class, 'updateAttribute']
    )->name('admin.products.scoring.attribute.update');


    Route::delete('/product/delete/{id}', [ProductAdminController::class, 'destroy'])->name('admin.product.destroy');
    Route::put('/products/{product}/toggle', [ProductAdminController::class, 'toggle'])->name('admin.products.toggle');
    Route::delete('/products/bulk-delete', [ProductAdminController::class, 'bulkDelete'])->name('admin.products.bulk-delete');
    Route::get('/products/attributes', [ProductAdminController::class, 'attributes'])->name('admin.products.attributes');

    Route::get('/products/{product}/labels', [ProductLabelController::class, 'edit'])->name('products.labels.edit');
    Route::put('/products/{product}/labels', [ProductLabelController::class, 'update'])->name('products.labels.update');

    // plan
    Route::get('/plans', [PlanController::class, 'index'])->name('admin.plan.index');
    Route::post('/plan/create', [PlanController::class, 'store'])->name('admin.plan.create');
    Route::patch('/plan/update/{id}', [PlanController::class, 'update'])->name('admin.plan.update');
    Route::delete('/plan/delete/{id}', [PlanController::class, 'destroy'])->name('admin.plan.destroy');
    Route::put('/plans/{plan}/toggle', [PlanController::class, 'toggle'])->name('admin.plan.toggle');

    // subscription 
    Route::get('/subscriptions', [SubscriptionAdminController::class, 'index'])->name('admin.subscription.index');
    Route::post('/subscription/create', [SubscriptionAdminController::class, 'store'])->name('admin.subscription.create');
    Route::patch('/subscription/update/{id}', [SubscriptionAdminController::class, 'update'])->name('admin.subscription.update');
    Route::delete('/subscription/delete/{id}', [SubscriptionAdminController::class, 'destroy'])->name('admin.subscription.destroy');
    Route::post('/subscriptions/{subscription}/cancel', [SubscriptionAdminController::class, 'cancel'])->name('admin.subscriptions.cancel');

    // order 
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('admin.order.index');
    Route::post('/order/create', [OrderAdminController::class, 'store'])->name('admin.order.create');
    Route::patch('/order/update/{id}', [OrderAdminController::class, 'update'])->name('admin.order.update');
    Route::delete('/order/delete/{id}', [OrderAdminController::class, 'destroy'])->name('admin.order.destroy');
    Route::post('/orders/{order}/approve', [OrderAdminController::class, 'approve'])->name('admin.order.approve');
    Route::post('/orders/{order}/reject', [OrderAdminController::class, 'reject'])->name('admin.order.reject');

    // report
    Route::get('/reports', [ReportAdminController::class, 'index'])->name('admin.report.index');
    Route::delete('/report/delete/{id}', [ReportAdminController::class, 'destroy'])->name('admin.report.destroy');
    Route::delete('/report/bulk-delete', [ReportAdminController::class, 'bulkDelete'])->name('admin.report.bulk-delete');

    // setting
    Route::get('/settings', [SettingAdminController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingAdminController::class, 'update'])->name('settings.update');

    // ad package
    Route::get('/ad-packages', [AdPackageController::class, 'index'])->name('admin.ad-packages.index');
    Route::post('/ad-package/create', [AdPackageController::class, 'store'])->name('admin.ad-package.create');
    Route::put('/ad-package/update/{id}', [AdPackageController::class, 'update'])->name('admin.ad-package.update');
    Route::delete('/ad-package/delete/{id}', [AdPackageController::class, 'destroy'])->name('admin.ad-package.destroy');
    Route::put('/ad-packages/{package}/toggle', [AdPackageController::class, 'toggle'])->name('admin.ad-packages.toggle');
    Route::delete('/ad-packages/bulk-delete', [AdPackageController::class, 'bulkDelete'])->name('admin.ad-packages.bulk-delete');

    // ad placement
    Route::get('/ad-placements', [AdPlacementController::class, 'index'])->name('admin.ad-placements.index');
    Route::post('/ad-placement/create', [AdPlacementController::class, 'store'])->name('admin.ad-placement.create');
    Route::put('/ad-placement/update/{id}', [AdPlacementController::class, 'update'])->name('admin.ad-placement.update');
    Route::delete('/ad-placement/delete/{id}', [AdPlacementController::class, 'destroy'])->name('admin.ad-placement.destroy');
    Route::put('/ad-placements/{placement}/toggle', [AdPlacementController::class, 'toggle'])->name('admin.ad-placements.toggle');
    Route::delete('/ad-placements/bulk-delete', [AdPlacementController::class, 'bulkDelete'])->name('admin.ad-placements.bulk-delete');

    // ad placement rate
    Route::get('/ad-placement-rates', [AdPlacementRateController::class, 'index'])->name('admin.ad-placement-rates.index');
    Route::post('/ad-placement-rate/create', [AdPlacementRateController::class, 'store'])->name('admin.ad-placement-rate.create');
    Route::put('/ad-placement-rate/update/{id}', [AdPlacementRateController::class, 'update'])->name('admin.ad-placement-rate.update');
    Route::delete('/ad-placement-rate/delete/{id}', [AdPlacementRateController::class, 'destroy'])->name('admin.ad-placement-rate.destroy');
    Route::put('/ad-placement-rates/{placement}/toggle', [AdPlacementRateController::class, 'toggle'])->name('admin.ad-placement-rates.toggle');
    Route::delete('/ad-placement-rates/bulk-delete', [AdPlacementRateController::class, 'bulkDelete'])->name('admin.ad-placement-rates.bulk-delete');


    // role & permission
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
