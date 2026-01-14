<?php

namespace App\Controllers\User;
use App\Controllers\BaseController;

class Auth extends BaseController {
    
    public function login() {
        return view('auth/login');
    }

    public function register() {
        return view('auth/register'); 
    }

    public function authenticate() {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (!empty($email) && !empty($password)) {
            // Yahan humne session set kiya
            $session->set(['user_email' => $email, 'isLoggedIn' => true]);
            
            // LANDING PAGE CHANGE: Ab ye Home par nahi, Dashboard par jayega
            return redirect()->to(site_url('user/dashboard'))->with('success', 'Welcome Back!');
        }
        return redirect()->back()->with('error', 'Fields cannot be empty');
    }

    public function doRegister() {
        return redirect()->to(base_url('auth/login'))->with('success', 'Account created! Please login.');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}