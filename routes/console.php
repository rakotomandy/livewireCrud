<?php

/**
 * Console (Artisan) command registrations.
 *
 * This file is where custom Artisan commands are registered. Each
 * `Artisan::command` call defines a one-off console command that can
 * be run from the terminal using `php artisan <name>`.
 */
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Example command provided by the starter kit. Run `php artisan inspire`
// to print a short inspirational quote in the terminal.
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
