<?php

namespace App\Controllers;

class LogoutController extends BaseController
{
    public function index()
    {
        // Session khatam karne ke liye
        $session = session();
        $session->destroy();

        // Login page par wapas bhejne ke liye (Sahi path 'auth/login' hai)
        return redirect()->to(base_url('auth/login'));
    }
}