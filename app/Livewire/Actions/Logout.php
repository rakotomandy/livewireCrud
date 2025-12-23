<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * Small action class intended to be invoked (e.g. by a route or component)
 * to perform a full logout sequence for the current web user.
 */
class Logout
{
    /**
     * Perform logout:
     * 1. Log the user out from the `web` guard.
     * 2. Invalidate the session to remove session data.
     * 3. Regenerate the CSRF token to prevent token fixation.
     * 4. Redirect the user to the homepage.
     *
     * The method is invokable so the class can be used directly as a callable.
     */
    public function __invoke()
    {
        Auth::guard('web')->logout();

        // Invalidate and regenerate token to harden against session fixation.
        Session::invalidate();
        Session::regenerateToken();

        return redirect('/');
    }
}
