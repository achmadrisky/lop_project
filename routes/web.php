<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\N8nController;
use App\Http\Controllers\AM\DashboardController as AmDashboard;
use App\Http\Controllers\AM\ProjectController as AmProjectController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// ── Root ──────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ── Dashboard redirect ────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    return match(Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'am'    => redirect()->route('am.dashboard'),
        'user'  => redirect()->route('user.dashboard'),
        default => redirect()->route('login'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');
// ── Admin ──────────────────────────────────────────────────────────────────

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'active', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');

        Route::get('projects/export', [AdminProjectController::class, 'export'])->name('projects.export');

        Route::resource('projects', AdminProjectController::class);
        Route::resource('customers', CustomerController::class)->except(['show']);

        Route::post('n8n/trigger', [N8nController::class, 'trigger'])->name('n8n.trigger');
        Route::get('n8n/logs',     [N8nController::class, 'logs'])->name('n8n.logs');

        // Project Updates — Admin bisa update semua project
        Route::get('projects/{project}/updates/create',          [AdminProjectController::class, 'createUpdate'])->name('projects.create-update');
        Route::post('projects/{project}/updates',                [AdminProjectController::class, 'storeUpdate'])->name('projects.store-update');
        Route::get('projects/{project}/updates/{update}/edit',   [AdminProjectController::class, 'editUpdate'])->name('projects.edit-update');
        Route::put('projects/{project}/updates/{update}',        [AdminProjectController::class, 'updateUpdate'])->name('projects.update-update');
        Route::delete('projects/{project}/updates/{update}',     [AdminProjectController::class, 'destroyUpdate'])->name('projects.destroy-update');
    });

// ── AM ─────────────────────────────────────────────────────────────────────
Route::prefix('am')
    ->name('am.')
    ->middleware(['auth', 'verified', 'active', 'role:am'])
    ->group(function () {

        Route::get('/dashboard', [AmDashboard::class, 'index'])->name('dashboard');

        Route::get('projects',                                  [AmProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/create',                           [AmProjectController::class, 'create'])->name('projects.create');
        Route::post('projects',                                 [AmProjectController::class, 'store'])->name('projects.store');
        Route::get('projects/{project}',                        [AmProjectController::class, 'show'])->name('projects.show');
        Route::get('projects/{project}/update',                 [AmProjectController::class, 'createUpdate'])->name('projects.create-update');
        Route::post('projects/{project}/update',                [AmProjectController::class, 'storeUpdate'])->name('projects.store-update');
        Route::get('projects/{project}/updates/{update}/edit',  [AmProjectController::class, 'editUpdate'])->name('projects.edit-update');
        Route::put('projects/{project}/updates/{update}',       [AmProjectController::class, 'updateUpdate'])->name('projects.update-update');
    });


// ── User/Viewer Routes ────────────────────────────────────────────────────
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'verified', 'active', 'role:user'])
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/projects',  [UserDashboardController::class, 'projects'])->name('projects');
        Route::get('/projects/{project}', [UserDashboardController::class, 'show'])->name('projects.show');
    });

require __DIR__.'/settings.php';