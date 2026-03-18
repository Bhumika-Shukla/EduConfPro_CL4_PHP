<?php

namespace App\Controllers\Admin;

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
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $adminModel->where('email', $email)->first();

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                $session->set([
                    'admin_id'   => $admin['id'], // 'admin_id' consistent rakhein
                    'user_email' => $admin['email'],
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

    // --- FORGOT PASSWORD LOGIC ---

    public function forgotInit()
    {
        session()->set(['admin_reset_id' => true, 'admin_step' => 'email']);
        return redirect()->to(base_url('admin/login'));
    }

    public function verifyResetEmail()
    {
        $email = $this->request->getPost('email');
        $model = new AdminModel();
        $admin = $model->where('email', $email)->first();

        if ($admin) {
            // Check agar favorite_color khali hai toh setup pe bhejo, nahi toh verify pe
            $step = empty($admin['favorite_color']) ? 'setup' : 'verify';
            
            session()->set([
                'admin_target_id' => $admin['id'],
                'admin_step'      => $step,
                'saved_color'     => $admin['favorite_color'] ?? ''
            ]);
            return redirect()->to(base_url('admin/login'));
        }
        return redirect()->back()->with('error', 'Admin email not found.');
    }

    public function processReset()
    {
        $mode = $this->request->getPost('mode');
        $model = new AdminModel();
        $id = session()->get('admin_target_id');

        if ($mode == 'setup') {
            $ans1 = trim($this->request->getPost('ans1'));
            $ans2 = trim($this->request->getPost('ans2'));

            if (strtolower($ans1) !== strtolower($ans2)) {
                return redirect()->back()->with('error', 'Both answers must match!');
            }

            // Database update
            $model->update($id, ['favorite_color' => strtolower($ans1)]);
            session()->set('admin_step', 'final');
        } 
        elseif ($mode == 'verify') {
            $userAns = strtolower(trim($this->request->getPost('ans1')));
            $dbAns = strtolower(trim(session()->get('saved_color')));

            if ($userAns === $dbAns) {
                session()->set('admin_step', 'final');
            } else {
                return redirect()->back()->with('error', 'Wrong color answer!');
            }
        }
        elseif ($mode == 'final') {
            $pass = $this->request->getPost('password');
            $conf = $this->request->getPost('conf_password');

            if ($pass !== $conf) {
                return redirect()->back()->with('error', 'Passwords do not match.');
            }

            $adminData = $model->find($id);
            $model->update($id, [
                'password' => password_hash($pass, PASSWORD_DEFAULT)
            ]);

            // Reset ke baad auto-login
            session()->set([
                'admin_id'   => $adminData['id'],
                'user_email' => $adminData['email'],
                'role'       => 'admin',
                'isLoggedIn' => true
            ]);

            // Clear reset sessions
            session()->remove(['admin_reset_id', 'admin_step', 'admin_target_id', 'saved_color']);
            return redirect()->to(base_url('admin/dashboard'));
        }
        
        return redirect()->to(base_url('admin/login'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'));
    }
}