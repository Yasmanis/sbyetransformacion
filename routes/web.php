<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BillingInformationController;
use App\Http\Controllers\BookVideoController;
use App\Http\Controllers\BrevoController;
use App\Http\Controllers\BriefIdeasController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SelectsController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FamiliesController;
use App\Http\Controllers\IntheMediaController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\ModulesController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\PrivateMsgController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductCategoryDiscountController;
use App\Http\Controllers\ProductCategoryOffersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDiscountController;
use App\Http\Controllers\ProductOffersController;
use App\Http\Controllers\ProductSubcategoryController;
use App\Http\Controllers\ProductSubcategoryDiscountController;
use App\Http\Controllers\ProductSubcategoryOffersController;
use App\Http\Controllers\PublicationsController;
use App\Http\Controllers\PublicationSubcategoryController;
use App\Http\Controllers\PushMessageController;
use App\Http\Controllers\RealityController;
use App\Http\Controllers\ReasonForReturnController;
use App\Http\Controllers\RecycleBinController;
use App\Http\Controllers\ReflectionController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SchoolTopicsController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\ShoppingController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SubtitleController;
use App\Http\Controllers\TestimonyController;
use App\Http\Controllers\TiketReplyController;
use App\Http\Controllers\UtilsController;
use App\Models\Category;
use App\Models\Configuration;
use App\Models\File;
use App\Models\Landing;
use App\Models\ProductSubcategory;
use App\Models\Testimony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Pusher\Pusher;
use Pusher\PushNotifications\PushNotifications;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/event', function () {
    //broadcast(new PushMessage('hola'));

    //event(new PushMessage('hola'));

    //event(new PushMessage('hello world'));

    $pusher = new Pusher('e63f90f776ecf0234b4e', '09a25e84a2a310ad02a2', '1930615', array('cluster' => 'us2'));
    $pusher->trigger('my-channel', 'my-event', [
        'title' => 'titulo',
        'text' => 'ejemplo de texto a mostrar',
        'icon' => 'mdi-account',
        'sent_at' => now(),
        'user' => auth()->user()->id
    ]);
});



Route::get('/listen', function () {
    return Inertia::render('pushmessages/notification');
});

Route::get('/', function () {
    return Inertia('landing/vivir_en_plenitud');
})->name('home');

Route::get('/liberacion_emocional', function () {
    $testimonies = Testimony::active()->type('text')->get();
    $subcategory = ProductSubcategory::with(['products' => fn($productQuery) => $productQuery->active()])->whereHas('products', fn($productQuery) => $productQuery->active())->where('name', 'aprender a liberar emocionalmente')->first();
    return Inertia('landing/free_learning', [
        'testimonies' => $testimonies,
        'subcategory' => $subcategory
    ]);
});

Route::get('/consulta_individual', function () {
    return Inertia('landing/consulta_individual');
});

Route::get('/maria', function () {
    return Inertia('landing/maria');
});

Route::get('/mi_enfoque', function () {
    return Inertia('landing/mi_enfoque');
});

Route::get('/tienda', [StoreController::class, 'index']);

Route::get('/landings/{url}', function ($url) {
    $landing = Landing::with('product')->firstWhere('url', $url);
    $testimonies = Testimony::active()->type('text')->get();
    return Inertia('landing/landing_template', [
        'landing' => $landing,
        'testimonies' => $testimonies
    ]);
});

Route::get('/publicaciones', [PublicationsController::class, 'index'])->name('publicaciones');

// Route::get('/publicaciones/{categ?}/{subcateg?}', function ($categ = null, $subcateg = null) {
//     $categories = Category::with([
//         'subcategories' => fn($query) => $query->orderBy('order', 'asc')
//     ])->where('public_access', true)->orderBy('order', 'ASC')->get();
//     $recent_files = File::publicAccess()->wherePrincipal()->orderBy('public_date', 'DESC')->take(6)->get();
//     $category = null;
//     $subcategory = null;
//     $testimonies = [];
//     if (count($categories) > 0) {
//         $category = $categories[0];
//     }
//     if (isset($categ)) {
//         $c = Category::find($categ);
//         if ($c && $c->public_access) {
//             $category = $c;
//         } else {
//             return to_route('publicaciones');
//         }
//     }
//     if (isset($category)) {
//         $queryFiles = File::query()->where('category_id', $category->id)->publicAccess()->wherePrincipal();
//         if (isset($subcateg)) {
//             $subcategory = PublicationSubcategory::find($subcateg);
//             $queryFiles->where('subcategory_id', $subcateg);
//         }
//         if ($category->sort_files) {
//             $queryFiles->orderBy('id', $category->sort_files);
//         } else {
//             $queryFiles->orderBy('fixed', 'DESC')->orderBy('order', 'ASC');
//         }
//         $category->files = $queryFiles->get();
//     }
//     return Inertia('landing/publicaciones', ['categories' => $categories, 'current_category' => $category, 'current_subcategory' => $subcategory, 'recent_files' => $recent_files, 'testimonies' => $testimonies])->with('error', 'asasdasd');
// })->name('publicaciones');

Route::get('/shared_data', function () {
    $categories = Category::publicAccess()->orderBy('order', 'ASC')->get();
    $courses = ProductSubcategory::with(['products' => fn($productQuery) => $productQuery->active()])->whereHas('products', fn($productQuery) => $productQuery->active())->get();
    return response()->json([
        'categories' => $categories,
        'courses' => $courses
    ]);
});

Route::get('/contactame', function () {
    return Inertia('landing/contactos');
})->name('contactame');

Route::get('/brevo', function () {
    return view('brevo');
});

Route::get('/legal', function () {
    $config = Configuration::where('key', 'legal')->first();
    return Inertia('landing/legal', ['config' => $config]);
});

Route::get('/private', function () {
    $config = Configuration::where('key', 'private')->first();
    return Inertia('landing/private', ['config' => $config]);
});

Route::get('/contracting', function () {
    $config = Configuration::where('key', 'conditions')->first();
    return Inertia('landing/contracting', ['config' => $config]);
});

Route::post('/config/{key}', function ($key) {
    $config = Configuration::where('key', $key)->first();
    return response()->json($config ?? null);
});

Route::post('/contacts/store', [ContactsController::class, 'store']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/authenticate', [AuthController::class, 'authenticate']);
Route::post('/getPassword', [AuthController::class, 'getPassword']);
Route::post('/buyer-register', [AuthController::class, 'buyerRegister']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('guest');

Route::prefix('/auth')->group(
    function () {
        Route::post('/config', [AuthController::class, 'config']);
    }
);

Route::get('/shared-file/{id}/{only_file?}', function ($id, $only = null) {
    $id = base64_decode($id);
    $file = File::find($id);
    if ($file != null) {
        if ($only) {
            $filePath = public_path() . '/storage/' . $file->path;

            if (!file_exists($filePath)) {
                abort(404);
            }

            // Determinar el tipo MIME dinámicamente
            $mime = mime_content_type($filePath);

            return response()->file($filePath, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline' // Para visualización en navegador
            ]);
        } else return Inertia('shared/file', [
            'file' => $file
        ]);
    }
    return redirect('not-found');
})->name('shared-file');

Route::get('/not-found', function () {
    return Inertia('errors/notFound');
})->name('not-found');

Route::get('/payments/create', [PaymentController::class, 'create'])->name('payment.create');
Route::post('/payments/store', [PaymentController::class, 'store'])->name('payment.store');
Route::get('/payments/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payments/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

Route::middleware(['auth', 'auth.session'])->group(function () {

    Route::post('/pusher/auth', function (Request $request) {
        $beamsClient = new PushNotifications(array(
            "instanceId" => "556c8ed1-ac33-4910-883f-16287ddf1ab8",
            "secretKey" => "E59B83DE274A8D03C12890A8B34599000CD80406A6963FB0E8D76D845AD443E6",
        ));
        $token = $beamsClient->generateToken(auth()->user()->id);
        return $token;
    });


    Route::group(['prefix' => 'utils'], function () {
        Route::post('/highlight', [UtilsController::class, 'highlight']);
        Route::post('/remove-highlighted', [UtilsController::class, 'removeHighlighted']);
        Route::post('/fixed', [UtilsController::class, 'fixed']);
        Route::post('/sorted-elements', [UtilsController::class, 'sortedElements']);
        Route::post('/sort-elements', [UtilsController::class, 'sortElements']);
        Route::post('/change-default-order-elements', [UtilsController::class, 'changeDefaultOrderElements']);
    });


    Route::get('/auth/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/auth/profile', [AuthController::class, 'saveProfile']);
    Route::post('/auth/subscribe', [AuthController::class, 'subscribe']);
    Route::post('/auth/change-avatar/{id?}', [AuthController::class, 'changeAvatar']);
    Route::post('/auth/store-new-book', [AuthController::class, 'storeNewBook']);
    Route::delete('/auth/delete-notification/{ids}', [AuthController::class, 'deleteNotification']);
    Route::post('/auth/read-unread-notification/{id}', [AuthController::class, 'readUnreadNotification']);
    Route::post('/auth/mark-notifications-as', [AuthController::class, 'markNotificationsAs']);
    Route::post('/auth/close-account', [AuthController::class, 'closeAccount']);
    Route::post('/auth/read-editorial-notification', [AuthController::class, 'readEditorialNotification']);

    Route::get('/admin', function () {
        return Inertia('home');
    });
    Route::resource('/admin/users', UserController::class);
    Route::get('/admin/users/calendar/{id}', [UserController::class, 'calendar']);
    Route::post('/admin/users/lock-unlock', [UserController::class, 'lockUnlock']);
    Route::post('/admin/users/change-password/{id}', [UserController::class, 'changePassword']);
    Route::post('/admin/users/change-my-password', [UserController::class, 'changeMyPassword']);
    Route::post('/admin/users/update-last-courses', [UserController::class, 'updateLastCourses']);
    Route::post('/admin/users/change-theme', [UserController::class, 'changeTheme']);
    Route::post('/admin/users/progress/{id}', [UserController::class, 'progress']);
    Route::post('/admin/users/comments/{id}', [UserController::class, 'comments']);
    Route::post('/admin/users/testimonies/{id}', [UserController::class, 'testimonies']);
    Route::post('/admin/users/save-colors', [UserController::class, 'saveColors']);
    Route::post('/admin/users/highlighted', [UserController::class, 'highlighted']);
    Route::post('/admin/users/change-manager', [UserController::class, 'changeManager']);
    Route::post('/admin/users/change-facilitator', [UserController::class, 'changeFacilitator']);

    Route::resource('/admin/rols', RoleController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::get('/admin/categories/{id}/files', [CategoryController::class, 'files']);
    Route::resource('/admin/chats', ChatController::class)->only(['index', 'update', 'destroy']);

    Route::resource('/admin/testimony', TestimonyController::class)->except(['update']);
    Route::post('/admin/testimony/{id}', [TestimonyController::class, 'update']);

    Route::resource('/admin/push-messages', PushMessageController::class);
    Route::get('/admin/push-messages/change-status/{id}', [PushMessageController::class, 'changeStatus']);
    Route::resource('/admin/campaigns', CampaignController::class);
    Route::resource('/admin/countries', CountryController::class);
    Route::resource('/admin/reason-for-return', ReasonForReturnController::class);
    Route::resource('/admin/products', ProductController::class);
    Route::resource('/admin/offers', ProductOffersController::class)->only(['store', 'update', 'destroy']);
    Route::resource('/admin/discounts', ProductDiscountController::class)->only(['store', 'update', 'destroy']);
    Route::resource('/admin/offers-category', ProductCategoryOffersController::class)->only(['store', 'update', 'destroy']);
    Route::resource('/admin/discounts-category', ProductCategoryDiscountController::class)->only(['store', 'update', 'destroy']);
    Route::resource('/admin/offers-subcategory', ProductSubcategoryOffersController::class)->only(['store', 'update', 'destroy']);
    Route::resource('/admin/discounts-subcategory', ProductSubcategoryDiscountController::class)->only(['store', 'update', 'destroy']);

    Route::post('/admin/products/offers-category/{id}', [ProductCategoryOffersController::class, 'index']);
    Route::post('/admin/products/discounts-category/{id}', [ProductCategoryDiscountController::class, 'index']);

    Route::post('/admin/products/offers-subcategory/{id}', [ProductSubcategoryOffersController::class, 'index']);
    Route::post('/admin/products/discounts-subcategory/{id}', [ProductSubcategoryDiscountController::class, 'index']);

    Route::post('/admin/products/offers/{id}', [ProductOffersController::class, 'index']);
    Route::post('/admin/products/discounts/{id}', [ProductDiscountController::class, 'index']);

    Route::post('/admin/offers-category/active/{id}', [ProductCategoryOffersController::class, 'active']);
    Route::post('/admin/discounts-category/active/{id}', [ProductCategoryDiscountController::class, 'active']);
    Route::post('/admin/offers-subcategory/active/{id}', [ProductSubcategoryOffersController::class, 'active']);
    Route::post('/admin/discounts-subcategory/active/{id}', [ProductSubcategoryDiscountController::class, 'active']);
    Route::post('/admin/offers/active/{id}', [ProductOffersController::class, 'active']);
    Route::post('/admin/discounts/active/{id}', [ProductDiscountController::class, 'active']);

    Route::post('/admin/products/subtitle', [ProductController::class, 'addSubtitle']);
    Route::put('/admin/products/subtitle/{id}', [ProductController::class, 'updateSubtitle']);
    Route::delete('/admin/products/subtitle/{id}', [ProductController::class, 'deleteSubtitle']);

    Route::resource('/admin/subtitles', SubtitleController::class)->only(['store', 'update', 'destroy']);

    Route::post('/admin/products/public/{id}', [ProductController::class, 'public']);
    Route::resource('/admin/product-categories', ProductCategoryController::class);
    Route::resource('/admin/product-subcategories', ProductSubcategoryController::class);
    Route::resource('/admin/users/payment-methods', PaymentMethodController::class)->except('index');
    Route::post('/admin/users/payment-methods/predetermined/{id}', [PaymentMethodController::class, 'predetermined']);
    Route::resource('/admin/users/billing-information', BillingInformationController::class)->except('index');
    Route::post('/admin/users/billing-information/predetermined/{id}', [BillingInformationController::class, 'predetermined']);
    Route::get('/admin/campaigns/logo/{id}', [CampaignController::class, 'logo']);
    Route::resource('/admin/briefideas', BriefIdeasController::class);
    Route::post('/admin/briefideas/fixed/{id}', [BriefIdeasController::class, 'fixed']);
    Route::post('/admin/briefideas/config-notification/{id}', [BriefIdeasController::class, 'configNotification']);
    Route::resource('/admin/messages', MessagesController::class);

    Route::post('/admin/testimony/publicated/{id}', [TestimonyController::class, 'publicated']);
    Route::post('/admin/testimony/store-from-publications', [TestimonyController::class, 'storeFromPublications']);

    Route::resource('/admin/school', BookVideoController::class);

    Route::get('/admin/cursos/{course}', [SchoolController::class, 'index']);
    Route::post('/admin/cursos/{course}', [SchoolController::class, 'store']);

    Route::resource('/admin/conference', ConferenceController::class);
    Route::resource('/admin/learning', LearningController::class);
    Route::resource('/admin/reality', RealityController::class);
    Route::resource('/admin/reflexiona', ReflectionController::class);
    Route::resource('/admin/schooltopics', SchoolTopicsController::class);
    Route::post('/admin/schooltopics/addResources', [SchoolTopicsController::class, 'addResource']);
    Route::delete('/admin/schooltopics/deleteResource/{id}', [SchoolTopicsController::class, 'deleteResource']);
    Route::post('/admin/schooltopics/update-video-percentaje-to-user', [SchoolTopicsController::class, 'updateVideoPercentage']);
    Route::post('/admin/schooltopics/add-message/{id}', [SchoolTopicsController::class, 'addMessage']);
    Route::post('/admin/schooltopics/edit-message/{id}', [SchoolTopicsController::class, 'editMessage']);
    Route::delete('/admin/schooltopics/delete-message/{id}', [SchoolTopicsController::class, 'deleteMsg']);
    Route::post('/admin/schooltopics/clear-chat/{id}', [SchoolTopicsController::class, 'clearChat']);
    Route::post('/admin/schooltopics/react-message/{id}', [SchoolTopicsController::class, 'reactMsg']);
    Route::post('/admin/schooltopics/highligth-message/{id}', [SchoolTopicsController::class, 'highligthMsg']);
    Route::post('/admin/schooltopics/add-attachment-message', [SchoolTopicsController::class, 'addAttachmentToMsg']);
    Route::post('/admin/schooltopics/get-messages-from-parent', [SchoolTopicsController::class, 'getMessagesFromParent']);
    Route::post('/admin/schooltopics/get-messages-from-topic/{id}', [SchoolTopicsController::class, 'getMessagesFromTopic']);
    Route::post('/admin/categories/public-access/{id}', [CategoryController::class, 'publicAccess']);
    Route::post('/admin/categories/private-area/{id}', [CategoryController::class, 'privateArea']);
    Route::resource('/admin/files', FileController::class);
    Route::resource('/admin/shopping', ShoppingController::class);
    Route::post('/admin/files/poster/{id}', [FileController::class, 'poster']);
    Route::post('/admin/files/public-access/{id}', [FileController::class, 'publicAccess']);
    Route::post('/admin/files/childs/{id}', [FileController::class, 'getChilds']);
    Route::resource('/admin/private-message', PrivateMsgController::class)->except(['index']);
    Route::get('/admin/private-message/download/{id}', [PrivateMsgController::class, 'download']);
    Route::post('/admin/private-message/highlight/{id}', [PrivateMsgController::class, 'highlight']);
    Route::put('/admin/private-message/read/{id}', [PrivateMsgController::class, 'read']);
    Route::resource('/admin/sections', SectionsController::class);
    Route::resource('/admin/landings', LandingController::class);

    Route::resource('/admin/post', PostController::class);
    Route::resource('/admin/newsletter', NewsletterController::class);
    Route::resource('/admin/en-los-medios', IntheMediaController::class);

    Route::post('/admin/plattforms/add-file-to-publication', [PlatformController::class, 'addFileToPublication']);

    Route::get('/admin/configuration/shopping', [ConfigurationController::class, 'shopping']);
    Route::get('/admin/configuration/publications', [ConfigurationController::class, 'publications']);
    Route::get('/admin/configuration/legal', [ConfigurationController::class, 'legal']);
    Route::get('/admin/configuration/private', [ConfigurationController::class, 'private']);
    Route::get('/admin/configuration/index/{keyName}', [ConfigurationController::class, 'index']);
    Route::post('/admin/configuration/save', [ConfigurationController::class, 'save']);
    Route::resource('/admin/tikets', ContactAdminController::class)->only(['index', 'store', 'destroy']);
    Route::post('/admin/tikets/reply', [ContactAdminController::class, 'reply']);
    Route::post('/admin/tikets/reply/{id}', [ContactAdminController::class, 'updateReply']);
    Route::post('/admin/tikets/add-attachment', [ContactAdminController::class, 'addAttachment']);
    Route::get('/admin/tikets/download-attachment/{id}', [ContactAdminController::class, 'download']);
    Route::resource('/admin/tikets-reply', TiketReplyController::class)->only(['store']);

    Route::resource('/admin/publication-subcategories', PublicationSubcategoryController::class);
    Route::get('/admin/publication-subcategories/{id}/files', [PublicationSubcategoryController::class, 'files']);
    Route::post('/admin/publication-subcategories/{id}/add-files', [PublicationSubcategoryController::class, 'addFiles']);
    Route::resource('/admin/families', FamiliesController::class);
    Route::get('/admin/families/subcategories/{familyId}', [FamiliesController::class, 'getSubcategoriesFromFamily']);

    Route::resource('/admin/notes', NotesController::class)->only(['store', 'update', 'destroy']);

    Route::post('/contacts/change-book-volume/{id}', [ContactsController::class, 'changeBookVolume']);

    Route::get('/logout', [AuthController::class, 'logout']);

    Route::prefix('admin/recycle-bin')->name('recycle-bin')->group(function () {
        Route::get('/', [RecycleBinController::class, 'index'])->name('index');
        Route::delete('/{id}', [RecycleBinController::class, 'destroy'])->name('destroy');
        Route::post('/restore', [RecycleBinController::class, 'restore'])->name('restore');
        Route::post('/empty-all', [RecycleBinController::class, 'emptyAll'])->name('empty-all');
    });

    Route::prefix('admin/documents')->group(function () {
        Route::post('/index/{id}', [DocumentController::class, 'index']);
        Route::post('/move/{id}', [DocumentController::class, 'move']);
        Route::post('/shared/{id}', [DocumentController::class, 'shared']);
        Route::get('/open/{id}', [DocumentController::class, 'open'])->name('documents.open');
        Route::get('/download/{id}', [DocumentController::class, 'download'])->name('documents.download');
    });
    Route::resource('/admin/documents', DocumentController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/admin/courses', CourseController::class);

    Route::resource('/admin/modules', ModulesController::class)->only(['index', 'update']);
});


Route::get('/download/{id}', [FileController::class, 'download']);
Route::post('/subscribe', [BrevoController::class, 'subscribe']);
Route::post('/send-question', [StoreController::class, 'sendQuestion']);

Route::get('/categories', [SelectsController::class, 'categories']);

Route::post('/publications-categories', [SelectsController::class, 'publicationsSubcategories']);
Route::get('/publications-categories/{id}', [SelectsController::class, 'publicationSubcategories']);

Route::get('/countries', [SelectsController::class, 'countries']);
Route::post('/provinces', [SelectsController::class, 'provinces']);
Route::post('/cities', [SelectsController::class, 'cities']);
Route::post('/roads', [SelectsController::class, 'roads']);
Route::post('/postal-codes', [SelectsController::class, 'postalCodes']);
Route::get('/type-of-files', [SelectsController::class, 'typeOfFiles']);

Route::get('/product-categories', [SelectsController::class, 'productCategories']);
Route::post('/product-subcategories', [SelectsController::class, 'productSubcategories']);

Route::get('/product-courses', [SelectsController::class, 'productCourses']);
Route::get('/products', [SelectsController::class, 'products']);
Route::get('/chat-modules', [SelectsController::class, 'chatModules']);
Route::post('/submodules', [SelectsController::class, 'submodules']);
Route::post('/chat-module-sections', [SelectsController::class, 'chatModuleSections']);
Route::post('/chat-section-topics', [SelectsController::class, 'chatSectionTopics']);
Route::get('/roles', [SelectsController::class, 'roles']);
Route::get('/permissions', [SelectsController::class, 'permissions']);
Route::get('/users', [SelectsController::class, 'users']);
Route::get('/select/models', [SelectsController::class, 'models']);
Route::get('/reasons-for-return', [SelectsController::class, 'reasonsForReturn']);
Route::post('/users', [SelectsController::class, 'users']);
Route::get('/category-nomenclatures/{key}', [SelectsController::class, 'sections']);
Route::get('/selects/campaigns', [SelectsController::class, 'campaigns']);
Route::get('/selects/families/{categoryId}', [SelectsController::class, 'families']);
