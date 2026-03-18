<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;

class Auth extends BaseController {
    
    public function login() {
        return view('auth/login');
    }

    public function authenticate() {
        $session = session();
        $db = \Config\Database::connect();
        
        $email = $this->request->getPost('email'); 
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        if (!empty($email) && !empty($password)) {
            $user = $db->table('users')->where('email', $email)->get()->getRowArray();

            if ($user && password_verify($password, $user['password'])) {
                if (strtolower($user['role']) !== strtolower($role)) {
                    return redirect()->back()->with('error', 'Role mismatch! You are registered as ' . $user['role']);
                }

                // Session set with proper keys
                $session->set([
                    'user_id'    => $user['id'], 
                    'username'   => $user['username'],
                    'email'      => $user['email'], 
                    'role'       => $user['role'], 
                    'isLoggedIn' => true
                ]);
                
                return ($role === 'student') ? redirect()->to(base_url('student/dashboard')) : redirect()->to(base_url('faculty/dashboard'));
            } else {
                return redirect()->back()->with('error', 'Invalid Email or Password');
            }
        }
        return redirect()->back()->with('error', 'All fields are required');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to(site_url('auth/login'));
    }
}