<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Models\Company;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Invitation Acceptance (NO AUTH)
|--------------------------------------------------------------------------
| Invited users are not logged in yet
*/
Route::get('/invitations/accept/{token}', [InvitationController::class, 'accept'])
    ->name('invitations.accept');

Route::post('/invitations/accept/{token}', [InvitationController::class, 'complete'])
    ->name('invitations.complete');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
            return view('dashboard.superadmin', [
                'companies' => Company::withCount('users')->get()
            ]);
        }

        if ($user->hasRole('Admin')) {
            return view('dashboard.admin');
        }

        if ($user->hasRole('Member')) {
            return view('dashboard.member');
        }

        abort(403);
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile (Laravel Breeze / Jetstream)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Short URLs (VIEW ONLY)
    |--------------------------------------------------------------------------
    | - Admin & Member can view (policy controlled)
    | - No create route on purpose
    */
    Route::get('/short-urls', [ShortUrlController::class, 'index'])
        ->middleware('can:viewAny,App\Models\ShortUrl')
        ->name('short-urls.index');

    Route::post('/short-urls', [ShortUrlController::class, 'store'])
        ->name('short-urls.store'); // will always 403 by policy

    /*
    |--------------------------------------------------------------------------
    | Invitations (Admin / SuperAdmin)
    |--------------------------------------------------------------------------
    */
    Route::get('/invite', [InvitationController::class, 'index'])
        ->name('invite.index');

    Route::get('/invite/create', [InvitationController::class, 'create'])
        ->name('invite.create');

    Route::post('/invite', [InvitationController::class, 'store'])
        ->name('invite.store');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (login, register, password reset)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
