<?php

namespace App\Controllers\Faculty;

use App\Controllers\BaseController;

class ProfileController extends BaseController
{
    protected $db;

    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Faculty details fetch karna (experience ki jagah year_exp use kiya hai)
        $builder = $this->db->table('users');
        $builder->select('users.*, faculty_profiles.department, faculty_profiles.year_exp, faculty_profiles.bio, faculty_profiles.phone, faculty_profiles.designation, faculty_profiles.employee_id');
        $builder->join('faculty_profiles', 'faculty_profiles.user_id = users.id', 'left');
        $builder->where('users.id', $userId);
        $data['faculty'] = $builder->get()->getRowArray();

        // View ko data pass karte waat 'faculty' key hi use karein
        return view('faculty/profile', $data);
    }

    public function update()
    {
        $session = session();
        $userId = $session->get('user_id');

        $profileData = [
            'phone'      => $this->request->getPost('phone'),
            'department' => $this->request->getPost('department'),
            'year_exp'   => $this->request->getPost('experience'), // year_exp column name
            'bio'        => $this->request->getPost('bio'),
        ];

        $builder = $this->db->table('faculty_profiles');
        $check = $builder->where('user_id', $userId)->get()->getRow();

        if ($check) {
            $builder->where('user_id', $userId)->update($profileData);
        } else {
            $profileData['user_id'] = $userId;
            $builder->insert($profileData);
        }

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updateProfile() {
        $userId = session()->get('user_id');

        $updateData = [
            'employee_id' => $this->request->getPost('employee_id'),
            'phone'       => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'department'  => $this->request->getPost('department'),
            'bio'         => $this->request->getPost('bio'),
        ];

        $builder = $this->db->table('faculty_profiles');
        $check = $builder->where('user_id', $userId)->get()->getRow();

        if ($check) {
            $builder->where('user_id', $userId)->update($updateData);
        } else {
            $updateData['user_id'] = $userId;
            $builder->insert($updateData);
        }

        if($this->request->getPost('full_name')) {
            $this->db->table('users')->where('id', $userId)->update(['username' => $this->request->getPost('full_name')]);
        }

        return redirect()->to(base_url('faculty/profile'))->with('success', 'Profile Updated Successfully!');
    }

    public function updatePassword() {
        $emailService = \Config\Services::email();
        $userId = session()->get('user_id');
        $newPassword = $this->request->getPost('new_password');
        
        $user = $this->db->table('users')->where('id', $userId)->get()->getRow();
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->table('users')->where('id', $userId)->update(['password' => $hashedPassword]);

        if ($user && isset($user->email)) {
            $emailService->setTo($user->email);
            $emailService->setFrom('security@educonfpro.com', 'EduConf Pro Admin');
            $emailService->setSubject('Account Security: Password Changed');
            $emailService->setMessage("Hello " . ($user->username ?? 'User') . ",\n\nYour password was successfully changed.");
            $emailService->send();
        }

        return redirect()->to(base_url('faculty/profile'))->with('success', 'Password Updated!');
    }
}