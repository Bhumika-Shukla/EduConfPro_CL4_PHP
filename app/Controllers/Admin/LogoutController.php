<?php

namespace App\Controllers\Admin; // Namespace update kiya
use App\Controllers\BaseController;

class LogoutController extends BaseController
{
    public function index()
    {
        $session = session();
        $session->destroy(); // Session khatam
        return redirect()->to('/login'); // Redirect to login page
    }
}