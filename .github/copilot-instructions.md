# AI Coding Assistant Instructions for liveWireCrud

## Project Overview
This is a **Laravel 12 + Livewire Flux** full-stack web application built with the official Laravel Livewire Starter Kit. The stack combines server-side rendering (Blade) with reactive UI components (Livewire Volt), authentication (Fortify), and Tailwind CSS styling (with Flux UI components).

## Core Architecture

### Framework & Core Packages
- **Laravel 12**: Full-stack PHP framework with blade templating
- **Livewire v2**: Real-time reactive components without writing JavaScript
- **Volt**: File-based Livewire component syntax (single `.blade.php` files with embedded PHP class)
- **Flux v2.9**: UI component library for Livewire (replaces manual Tailwind components)
- **Fortify**: Authentication scaffolding (login, registration, 2FA, password reset)
- **Tailwind CSS v4**: Utility-first styling via Vite

### Build Pipeline
- **Vite**: Dev server and asset bundler (configured in [vite.config.js](vite.config.js))
- **Tailwind CSS plugin for Vite**: Processes CSS automatically
- **Laravel Vite Plugin**: Links Laravel blade templates to bundled assets
- **Dev commands**: `npm run dev` (watch mode), `npm run build` (production)

## Key Patterns & Conventions

### 1. Volt Components (Modern Livewire Pattern)
Components live in `resources/views/livewire/` as `.blade.php` files with embedded PHP classes. Example in [settings/profile.blade.php](resources/views/livewire/settings/profile.blade.php):

```php
<?php
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    
    public function mount(): void { /*...*/ }
    public function updateProfileInformation(): void { /*...*/ }
};
?>
<div><!-- Blade template --></div>
```

**Pattern**: Properties are reactive (state); methods handle user interactions. Use `#[Validate]` attributes for form validation.

### 2. Routing with Volt Routes
In [routes/web.php](routes/web.php), Volt components are routed directly:

```php
Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
```

Maps to `resources/views/livewire/settings/profile.blade.php`. No controllers needed for simple pages.

### 3. Authentication Flow
- **Fortify handles**: Login, registration, password reset, 2FA (configured via [config/fortify.php](config/fortify.php))
- **Middleware**: Routes protected with `['auth', 'verified']` in web.php
- **User Model**: Located at [app/Models/User.php](app/Models/User.php); uses Fortify's traits
- **Verification**: Two-factor columns added via migration [2025_09_02_075243_add_two_factor_columns_to_users_table.php](database/migrations/2025_09_02_075243_add_two_factor_columns_to_users_table.php)

### 4. Blade Component Layout Structure
Located in `resources/views/components/`:
- **`layouts/app/sidebar.blade.php`**: Main app layout with Flux sidebar/header; uses `{{ $slot }}` for content
- Settings components use this layout via `<x-app-layout>` wrapper
- Flux components (`<flux:sidebar>`, `<flux:menu>`, `<flux:dropdown>`) handle navigation UI

## Testing & Development Workflows

### Testing Framework
- **Pest v3.8** (Laravel's modern test runner, syntax sugar over PHPUnit)
- **Location**: `tests/Feature/` and `tests/Unit/`
- **Config**: [phpunit.xml](phpunit.xml) uses in-memory SQLite for tests
- **Traits**: `RefreshDatabase` auto-resets DB between test runs

**Run tests**: `./vendor/bin/pest` or `php artisan test`

### Database Setup
- **Migrations**: Located in `database/migrations/`
- **Factories**: User factory in [database/factories/UserFactory.php](database/factories/UserFactory.php)
- **Connection**: Default SQLite or MySQL (configured in [config/database.php](config/database.php))

## File Structure Conventions

```
app/Livewire/Actions/        # Shared Livewire actions (reusable logic)
app/Models/                  # Eloquent models (User, etc.)
app/Http/Controllers/        # Controllers (minimal in this project)
resources/views/livewire/    # Volt components (primary)
resources/views/components/  # Blade components (layouts, UI pieces)
resources/css/app.css        # Tailwind entry point
resources/js/app.js          # Client-side JS entry
database/migrations/         # Schema changes
tests/Feature/               # Integration tests (test full request flow)
tests/Unit/                  # Unit tests (isolated logic)
```

## Development Commands

```bash
# Setup (first time)
composer setup  # Runs install, key-generate, migrate, npm install, npm build

# Daily development
npm run dev                    # Vite watch + Tailwind compilation
php artisan migrate            # Run pending migrations
php artisan tinker             # Interactive PHP shell for testing
./vendor/bin/pest              # Run all tests
./vendor/bin/pest tests/Feature/DashboardTest.php  # Run single test
php artisan route:list         # See all routes
```

## Code Quality & Standards

- **PHP Linter**: Pint v1.24 (Laravel's opinionated formatter)
  - Run: `php artisan pint` or `composer pint`
- **Type hints**: Fully typed (PHP 8.2+ strict mode)
- **Form validation**: Use Livewire `validate()` method with Illuminate\Validation rules (see profile component)

## Critical Integration Points

1. **User State**: Always use `Auth::user()` or `auth()->user()` (auth facade); never assume user exists without middleware guard
2. **Livewire Directives**: 
   - `wire:navigate` on links for SPA-like navigation without full page reload
   - `wire:submit.prevent` on forms to prevent default submission
3. **Flux Components**: Replace raw Tailwind divs—use `<flux:button>`, `<flux:input>`, `<flux:card>` for consistency
4. **Session/Messages**: Use Laravel's `Session::flash()` or Livewire's `$this->dispatch()` for notifications

## When Creating New Features

1. **CRUD pages**: Create Volt component in `resources/views/livewire/{feature}/` with mount(), edit(), save(), delete() methods
2. **Shared logic**: Extract to `app/Livewire/Actions/{FeatureName}.php` class for reusability
3. **Models**: Add to `app/Models/`, use type hints, define relationships
4. **Routes**: Add to [routes/web.php](routes/web.php) using `Volt::route()` or `Route::` closures for simple endpoints
5. **Tests**: Create in `tests/Feature/{FeatureName}Test.php`, use factories to seed data
6. **Styling**: Use Tailwind utilities + Flux components; avoid custom CSS unless necessary

## Environment & Configuration

- **.env vars**: `APP_NAME`, `APP_ENV`, `DB_CONNECTION`, `MAIL_MAILER` (see .env.example)
- **Services**: Mail, cache, queue all configurable via config files in `config/` directory
- **Debugging**: Use `dd()` in Livewire components or `Log::info()` for logging; check `storage/logs/laravel.log`

---

**Last Updated**: December 2025 | **Target AI Models**: Claude, GPT-4, Copilot
