<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;

class ProfileController extends BaseController {
    public function index() {
        $session = session();
        
        // Session se data nikal kar array mein daalein
        $data = [
            'full_name' => $session->get('full_name'),
            'email'     => $session->get('email'),
            'phone'     => $session->get('phone'),
            'dob'       => $session->get('dob'), // Agar database mein hai
            'college'   => $session->get('college'), // Agar database mein hai
            'role'      => $session->get('role')
        ];

        return view('student/profile', $data);
    }

    public function update() {
        // Yahan update ka logic aayega (Model call karke save karna)
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}