<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Controllers\BaseController;

class LoginController extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function doLogin()
    {
        $session = session();
        $userModel = new UserModel();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $selectedRole = $this->request->getPost('role');

        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                // Role mismatch check
                if (strtolower($user['role']) !== strtolower($selectedRole)) {
                    return redirect()->back()->withInput()->with('error', "You are not registered as a " . ucfirst($selectedRole));
                }

                // Updated Session Keys to match your Dashboard & EventController
                $sessionData = [
                    'user_id'    => $user['id'],
                    'username'   => $user['username'], // matching EventController
                    'email'      => $user['email'],    // matching EventController
                    'role'       => $user['role'],
                    'isLoggedIn' => true,
                ];
                
                if ($user['role'] == 'faculty') {
                    $sessionData['faculty_id'] = $user['id'];
                }

                $session->set($sessionData);

                // Redirect based on role
                switch ($user['role']) {
                    case 'student':
                        return redirect()->to(base_url('student/dashboard'));
                    case 'faculty':
                        return redirect()->to(base_url('faculty/dashboard'));
                    case 'admin':
                        return redirect()->to(base_url('admin/dashboard'));
                    default:
                        return redirect()->to(base_url('/'));
                }
                
            } else {
                return redirect()->back()->withInput()->with('error', 'Invalid Password.');
            }
        } else {
            return redirect()->back()->withInput()->with('error', 'Email not found.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}