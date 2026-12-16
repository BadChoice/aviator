<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/applications', \App\Livewire\Applications\Index::class)->name('applications.index');
Route::get('/applications/{application}', \App\Livewire\Applications\Show::class)->name('applications.show');
Route::get('/sales', \App\Livewire\Sales\Index::class)->name('sales.index');
Route::get('/sales/dailySummary', \App\Livewire\Sales\Dailysummary::class)->name('sales.daily');

Route::get('/search', \App\Livewire\Appstore\Search::class)->name('appstore.search');
Route::get('/steam/reviews', \App\Livewire\Steamworks\Reviews::class)->name('steamworks.reviews');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    Route::get('/apple-ads/campaigns', \App\Livewire\AppleAds\Campaigns\Index::class)
        ->name('apple-ads.campaigns.index');
    Route::get('/apple-ads/campaigns/{campaign}', \App\Livewire\AppleAds\Campaigns\Show::class)
        ->name('apple-ads.campaigns.show');
});
