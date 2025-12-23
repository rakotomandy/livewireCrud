## Project overview and beginner-friendly notes

This file explains key JSON/JS configuration files and how they fit
into the project. It is safe to read — do not modify `composer.json`
or `package.json` directly unless you know Composer / npm.

1) `composer.json` (PHP dependencies)
- Lists the PHP packages required by the project (Laravel, Fortify,
  Livewire, etc.). Composer installs these packages into `vendor/`.
- Common commands:

```
composer install        # install PHP dependencies
composer update         # update them (be careful in production)
```

2) `package.json` (node / frontend dependencies)
- Lists JS tools like Vite, Tailwind and helper build scripts.
- Common commands:

```
# install node modules
npm install

# start dev server (vite) for frontend asset compilation
npm run dev

# build production-ready assets
npm run build
```

3) `vite.config.js`
- Configures Vite to compile `resources/css/app.css` and
  `resources/js/app.js` and to enable automatic refresh during
  development.

4) Running the app locally (common steps)

```
# install PHP deps
composer install

# copy env and set app key
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate

# install JS deps and build assets for dev
npm install
npm run dev

# run the local dev server
php artisan serve
```

See the in-repo `README` or starter-kit docs for more details.
