<?php


use App\Http\Controllers\Web\Admin\AdminSettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

use App\Http\Middleware\XSSProtection;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminMiddleware;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\adminController;
use App\Http\Controllers\FundraiserController;
use App\Http\Controllers\Web\MessageController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\CampaignDetailController;
use App\Http\Controllers\CampaignUpdateController;

use App\Http\Controllers\Web\Admin\UserController;
use App\Http\Controllers\Web\PermissionController;


use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CharityCampaignController;

use App\Http\Controllers\PersonalCampaignController;
use App\Http\Controllers\Web\Admin\CharityController;
use App\Http\Controllers\Web\Admin\CategoryController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CharityController as UserCharityController;
use App\Http\Controllers\CampaignController as userCampaignsController;
use App\Http\Controllers\Web\Admin\CharityController as AdminCharityController;
use App\Http\Controllers\Web\Admin\CampaignController as adminCampaignController;
use App\Http\Controllers\Web\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\DonationController as UserDonationController;

// use App\Http\Controllers\Web\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\ChatBotController;



Route::get('/', [HomeController::class, 'index'])->middleware([LocaleMiddleware::class])->name('welcome');
Route::get('about', [HomeController::class, 'about'])->middleware([LocaleMiddleware::class])->name('about');
Route::get('contact', [HomeController::class, 'contact'])->middleware([LocaleMiddleware::class])->name('contact');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified', LocaleMiddleware::class])->name('dashboard');

Route::get('/dashboard', [adminController::class, 'totalCount'])
    ->middleware(['auth', 'verified', LocaleMiddleware::class])
    ->name('dashboard');
// Verification routes
Route::get('/verify-email-form', [RegisteredUserController::class, 'showVerificationForm'])->name('verify.email.form');
Route::post('/verify-email', [RegisteredUserController::class, 'verifyCode'])->name('verify.email.submit');
Route::post('/resend-code', [RegisteredUserController::class, 'resendCode'])->name('resend.code');

//socialite routes
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::post('/change-language', [LocaleController::class, 'changePost'])->name('language.change.post');


Route::middleware(['auth', 'log-request'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profiles.index');
    Route::get('/campaign', [ProfileController::class, 'index'])->name('profiles.campaign');
    Route::get('/campaign_update/info/{id}', [ProfileController::class, 'show'])->name('profiles.campaign_update');
    Route::match(['get', 'put'], '/profile/{userId}', [ProfileController::class, 'edit'])->name('profiles.edit');

    Route::get('profile/campaigns', [ProfileController::class, 'index'])->name('profiles.campaigns');
    Route::get('donation', [ProfileController::class, 'index'])->name('profiles.donations');
    // Use Route::put() if you're going RESTful
    Route::put('profile/update/{userId}', [ProfileController::class, 'update'])->name('profiles.update');



    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'log-request', 'xss-protection'])->group(function () {
    Route::get('/admin/index', [adminController::class, 'index'])->name('admin.index');

    // Route::get('/admin/categories/index', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    //  Route::get('/admin/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    //  Route::post('/admin/categories/store', [AdminCategoryController::class, 'store'])->name('admin.categories.store');

    // Admin Route to edit a user's roles and permissions
    // Route::get('/admin/edit/{userId}', [adminController::class, 'editUserPermissions'])->name('admin.edit');
    // Admin Route to assign roles and permissions to a user

    Route::post('/admin/assign', [adminController::class, 'assignPermissions'])->name('admin.assign');
    Route::delete('/admin/delete-user/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
});
// Routes for Role CRUD Operations
Route::prefix('messages')->name('messages.')->middleware(['auth'])->group(function () {
    // Display all roles
    Route::get('/', [MessageController::class, 'index'])->name('index');

    // Display form for creating a new role
    Route::get('create', [MessageController::class, 'create'])->name('create');

    // Store a newly created message
    Route::post('store', [MessageController::class, 'store'])->name('store');

    // Display form for editing an existing message
    Route::get('{message}/edit', [MessageController::class, 'edit'])->name('edit');

    // Update the message
    Route::put('{message}', [MessageController::class, 'update'])->name('update');

    // Delete a message
    Route::delete('{message}/{key}', [MessageController::class, 'destroy'])->name('destroy');
});


// Routes for Role CRUD Operations
Route::prefix('roles')->name('roles.')->middleware(['auth', 'xss-protection'])->group(function () {
    // Display all roles
    Route::get('/', [RoleController::class, 'index'])->name('index');

    // Display form for creating a new role
    Route::get('create', [RoleController::class, 'create'])->name('create');

    // Store a newly created role
    Route::post('store', [RoleController::class, 'store'])->name('store');

    // Display form for editing an existing role
    Route::get('{role}/edit', [RoleController::class, 'edit'])->name('edit');

    // Update the role
    Route::put('{role}', [RoleController::class, 'update'])->name('update');

    // Delete a role
    Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy');
});

// Routes for Permission CRUD Operations
Route::prefix('permissions')->name('permissions.')->middleware(['auth'])->group(function () {
    // Display all permissions
    Route::get('/', [PermissionController::class, 'index'])->name('index');

    // Display form for creating a new permission
    Route::get('create', [PermissionController::class, 'create'])->name('create');

    // Store a newly created permission
    Route::post('store', [PermissionController::class, 'store'])->name('store');

    // Display form for editing an existing permission
    Route::get('{permission}/edit', [PermissionController::class, 'edit'])->name('edit');

    // Update the permission
    Route::put('{permission}', [PermissionController::class, 'update'])->name('update');

    // Delete a permission
    Route::delete('{permission}', [PermissionController::class, 'destroy'])->name('destroy');
});

Route::get('/payment/select', [PaymentController::class, 'showPaymentForm'])->name('payment.select');
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'paymentCancel'])->name('payment.cancel');

//Personal Campagins

// Route::get('/personal-campaigns', [userCampaignsController::class, 'viewPersonal'])->name('personalCampagins');
// Route::get('/charity-campaigns', [userCampaignsController::class, 'viewCharity'])->name('charityCampagins');
// Route::get('/charityCauses-campaigns', [userCampaignsController::class, 'charityCauses'])->name('charityCauses');


Route::middleware([LocaleMiddleware::class])->group(function () {
    // Route::get('/personal-campaigns', [userCampaignsController::class, 'viewPersonal'])->name('personalCampagins');
    // Route::get('/charity-campaigns', [userCampaignsController::class, 'viewCharity'])->name('charityCampagins');
    // Route::get('/charityCauses-campaigns', [userCampaignsController::class, 'charityCauses'])->name('charityCauses');

    // Route::get('/campaignStory', [CampaignDetailController::class, 'index'])->name('campaignStory');
    Route::get('/campaignStory', [CampaignDetailController::class, 'show'])->name('campaignDetails.campaignStory');

    Route::get('/campaignUpdate', [CampaignDetailController::class, 'show'])->name('campaignDetails.campaignUpdate');
    Route::get('/campaignDonation', [CampaignDetailController::class, 'show'])->name('campaignDetails.campaignDonation');
    Route::get('/donateForm/{id}', [CampaignDetailController::class, 'show'])->name('user_donations.donateForm');

    Route::get('/fundraiser', [userCampaignsController::class, 'index'])->name('user.herosection');
    Route::get('/startFundraiser', [userCampaignsController::class, 'index'])->name('user.start');

    Route::get('/personal-fundraiser/create', [userCampaignsController::class, 'PersonalFundraiser'])->name('personalFundraiser.create');
    Route::get('/charity-fundraiser/create', [userCampaignsController::class, 'CharityFundraiser'])->name('charityFundraiser.create');
});





// Route::middleware(['auth'])->group(function () {

    Route::resource('personal_campaigns', PersonalCampaignController::class);
    Route::resource('charity_campaigns', CharityCampaignController::class);
    Route::resource('charity', UserCharityController::class);
    Route::get('/charities/filter', [UserCharityController::class, 'filter'])->name('charities.filter');


    Route::resource('/campaign_update', CampaignUpdateController::class);
    Route::get('campaigns/{campaign}/updates', [CampaignUpdateController::class, 'showByCampaign'])
     ->name('campaignDetails.campaignUpdate');
     Route::get('/campaigns/{campaign}/donations', [DonationController::class, 'donationsByCampaign'])
    ->name('campaignDetails.campaignDonation');
    Route::resource('user_donations', UserDonationController::class);

// });


//feat: category module
    Route::middleware(['auth', 'admin-editor', LocaleMiddleware::class])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('users', UserController::class);

    Route::resource('campaigns', adminCampaignController::class);
    Route::resource('charities', AdminCharityController::class);
    Route::resource('donations', AdminDonationController::class);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/notifications', function (Request $request) {
        return $request->user()->unreadNotifications()->take(100)->get();
    });

    // Mark notification as read
    Route::post('/notifications/{id}/read', function (Request $request, $id) {
        $notification = $request->user()->unreadNotifications()->where('id', $id)->first();



        if ($notification) {
            $notification->markAsRead();
            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'not_found'], 404);
    });

});

});
Route::middleware(['auth', 'admin', LocaleMiddleware::class])->group(function () {
    Route::put('/campaigns/{campaign}/approval', [adminCampaignController::class, 'handleApproval'])
    ->name('campaigns.handleApproval');

    Route::put('/charities/{charity}/approval', [adminCharityController::class, 'handleApproval'])
    ->name('charities.handleApproval');
    Route::patch('/admin/users/update-role', [UserController::class, 'assignRole'])->name('admin.users.update-role');


});

Route::post('/change-locale', [LocaleController::class, 'changePost'])->name('locale.change');
Route::get('/settings', function () {
    return view('settings.index');
})->middleware([LocaleMiddleware::class])->name('admin.settings.index');
// For clearing cache
Route::get('/settings/clear-cache', [AdminSettingController::class, 'clearCache'])->name('settings.cache.clear');
Route::get('/settings/logs', [AdminSettingController::class, 'logs'])->name('settings.logs');
// Route::post('/chatbot', [ChatbotController::class, 'handle'])->name('chatbot');


// Route::post('/chatbot', [ChatbotController::class, 'handle']);
// Route::post('/chatbot', function (Request $request) {
//     $message = $request->input('message');

//     // Example logic
//     return response()->json([
//         'reply' => 'Hello! You said: ' . $message
//     ]);
// });
Route::post('/chatbot', [ChatbotController::class, 'aiReply']);



require __DIR__ . '/auth.php';

