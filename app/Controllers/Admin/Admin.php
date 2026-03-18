<?php

namespace App\Controllers\Admin; // namespace sahi hona chahiye

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('admin/login');
    }

    public function authenticate()
    {
        $session = session();
        $adminModel = new AdminModel();
        
        // Form field names 'email' aur 'password' honi chahiye (view se match karein)
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $adminModel->where('email', $email)->first();

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                $session->set([
                    'user_id'    => $admin['id'],
                    'email'      => $admin['email'],
                    'role'       => 'admin',
                    'isLoggedIn' => true
                ]);
                return redirect()->to(base_url('admin/dashboard'));
            } else {
                return redirect()->back()->with('error', 'Wrong Password!');
            }
        } else {
            return redirect()->back()->with('error', 'Invalid Email');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}