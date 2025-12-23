

 <?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

// Public routes
// Home page: simple closure that returns the `welcome` view.
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard view: uses a static view response. Protected by `auth` and `verified`
// middleware so only logged-in users with verified email addresses can access it.
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grouped routes that require authentication. All routes inside this group
// assume the user is authenticated and can use `auth()`/`Auth::user()` safely.
Route::middleware(['auth'])->group(function () {
    // Redirect the bare `/settings` path to the profile settings page.
    Route::redirect('settings', 'settings/profile');

    // Volt routes map friendly URLs to Livewire Volt components.
    // Each `Volt::route` registers a route that renders the corresponding
    // Volt component under `resources/views/livewire/...`.
    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    // Two-factor settings route. This route conditionally applies the
    // `password.confirm` middleware when Fortify's two-factor feature is
    // enabled and additionally configured to require password confirmation.
    // `when()` returns the middleware array only when the condition is true.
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
});
