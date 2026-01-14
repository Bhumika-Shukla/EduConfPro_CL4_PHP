<?php

namespace App\Controllers;
use App\Controllers\BaseController;

class LoginController extends BaseController
{
    public function index()
    {
        return view('auth/login'); 
    }

    // Ye raha wo 'doLogin' jo aapne form ke action mein likha hai
    public function doLogin()
    {
        // 1. Yahan login logic hota hai (Email/Password check)
        
        // 2. Agar sab sahi hai, toh redirect karein Dashboard par
        // Humne dashboard ko 'user_panel' folder ke andar rakha hai
        return redirect()->to(site_url('user/dashboard'));
    }
}