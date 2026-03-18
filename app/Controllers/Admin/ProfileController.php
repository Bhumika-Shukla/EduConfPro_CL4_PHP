<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class ProfileController extends BaseController {

    public function index() {
        $db = \Config\Database::connect();
        $adminId = session()->get('admin_id'); 
        
        if (!$adminId) {
            return redirect()->to('admin/login')->with('error', 'Please login first');
        }

        $data['admin'] = $db->table('admins')->where('id', $adminId)->get()->getRowArray();
        return view('admin/admin_profile', $data);
    }

    public function update() {
        $db = \Config\Database::connect();
        $id = session()->get('admin_id');
        
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');

        if (!empty($name) && !empty($email)) {
            $db->table('admins')->where('id', $id)->update([
                'name'  => $name,
                'email' => $email
            ]);
            
            // Session update karein taki sidebar/header mein naya naam dikhe
            session()->set('user_name', $name);
            session()->set('user_email', $email);

            return redirect()->back()->with('success', 'Profile Updated Successfully!');
        }

        return redirect()->back()->with('error', 'All fields are required!');
    }

    public function changePassword() {
        $db = \Config\Database::connect();
        $id = session()->get('admin_id');
        
        $newPass = $this->request->getPost('new_password');
        $confPass = $this->request->getPost('confirm_password');

        if (empty($newPass)) {
            return redirect()->back()->with('error', 'Password cannot be empty!');
        }

        if ($newPass !== $confPass) {
            return redirect()->back()->with('error', 'Passwords do not match!');
        }

        $hashedPass = password_hash($newPass, PASSWORD_DEFAULT);
        $db->table('admins')->where('id', $id)->update(['password' => $hashedPass]);

        return redirect()->back()->with('success', 'Password changed successfully!');
    }
}