<?php

use App\Http\Controllers\Admin\LeadExportController;
use App\Http\Controllers\LeadController;
use App\Livewire\Admin\Account;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Leads;
use App\Livewire\Admin\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public landing page and its lead form
Route::view('/', 'landing')->name('home');
Route::post('/leads', [LeadController::class, 'store'])->middleware('throttle:6,1')->name('leads.store');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', Login::class)->middleware('guest')->name('login');

    Route::middleware('auth')->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('/leads', Leads::class)->name('leads');
        Route::get('/leads/export', LeadExportController::class)->name('leads.export');
        Route::get('/account', Account::class)->name('account');

        Route::post('/logout', function (Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});
