<?php

use App\Livewire\Dashboard\DashboardPage;
use App\Livewire\Main\MainPage;
use App\Livewire\Projects\ProjectsPage;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

//Route::get('/', function () {
//    return view('welcome');
//})->name('home');

/**
 * صفحه اصلی
 */
Route::get('/', MainPage::class)->name('main');

/**
 * داشبورد
 */
Route::get('/dashboard', DashboardPage::class)->name('dashboard');

/**
 * پروژه ها
 */
Route::get('/projects', ProjectsPage::class)->name('projects');

/**
 * زبان
 */
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fa'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');


/**
 * احراز هویت
 */
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
