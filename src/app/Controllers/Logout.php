<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Controllers\LoginController;

/**
 * Logging out changes state, so it is a POST behind CSRF like every other
 * change in the app. Shield declares it as a plain GET link, which anything
 * able to load an image or a URL on the page could trigger for a logged-in
 * user; its own action is reused as is, only the way to reach it changes.
 */
class Logout extends LoginController
{
    /**
     * An old bookmark or a link from before the change: nothing is logged
     * out by a GET, the visitor just lands on the home page.
     */
    public function moved(): RedirectResponse
    {
        return redirect()->to('/');
    }
}
