<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ProfileController,
    RoleWebController,
    FeederController,
    UserController,
    NotificationController,
    PermissionController
};
 
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    // 📌 🔐 Login & Google OAuth
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

    // 📌 Lupa Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    // 📌 Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});


Route::middleware(['auth'])->group(function () {

    Route::name('notification.')->group(function () {
        Route::post('/notification/{id}/read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/all/read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');
    Route::post('/profiles', [ProfileController::class, 'store'])->name('profiles.store');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'title' => 'Dashboard '
        ]);
    })->name('dashboard');
});

// --- Bagian Manajemen User, Role, & Permission ---
// Sebelumnya menggunakan role:Super Admin|HR Staff
Route::middleware(['auth', 'can:manage.user|manage.role|manage.permission'])->group(function () {
    
    // User Management
    Route::get('/users/json', [UserController::class, 'getAll'])->name('users.json');
    Route::get('/users/{id}/roles', [UserController::class, 'getRoles']);
    Route::post('/users/{id}/roles', [UserController::class, 'updateRoles']);
    Route::post('/account/update', [UserController::class, 'updateAccount'])->name('account.update');
    Route::post('/account/credentials', [UserController::class, 'updateCredential'])->name('account.credential.update');
    
    // Keamanan Ketat: Hanya yang punya izin spesifik bisa decrypt password
    Route::get('/users/{id}/decrypt-password', [UserController::class, 'decryptPassword'])
        ->middleware('can:manage.user') 
        ->name('users.decrypt-password');

    // Permission Management
    Route::prefix('permissions')->group(function () {
        Route::get('/', [PermissionController::class, 'getAll'])->name('permissions.index');
        Route::get('/{id}', [PermissionController::class, 'show']);
        Route::post('/', [PermissionController::class, 'store']);
        Route::put('/{id}', [PermissionController::class, 'update']);
    });

    // Role Management
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleWebController::class, 'getAll'])->name('role.index');
        Route::get('/{id}', [RoleWebController::class, 'show']);
        Route::post('/', [RoleWebController::class, 'store']);
        Route::put('/{id}', [RoleWebController::class, 'update']);
        Route::get('/{id}/permissions', [RoleWebController::class, 'getPermissions']);
        Route::post('/{id}/permissions', [RoleWebController::class, 'updatePermissions']);
    });

    // View Routes
    Route::get('/systemuser', fn() => view('system.user', ['title' => 'Manajemen User']))->name('system.user');
    Route::get('/systemrole', fn() => view('system.role', ['title' => 'Manajemen Role']))->name('system.role');
    Route::get('/systempermission', fn() => view('system.permission', ['title' => 'Manajemen Permission']))->name('system.permission');
});

// --- Bagian Feeder ---
// Menyelaraskan dengan permission manage.feeder dari seeder
Route::middleware(['auth', 'can:manage.feeder'])->group(function () {
    Route::group(['prefix' => 'feeder'], function () {
        Route::get('manages/view', [FeederController::class, 'view'])->name('feeder.manages.view');
        Route::post('{hashid}/token', [FeederController::class, 'token'])->name('feeder.token');
        Route::resource('manages', FeederController::class);
    });
});