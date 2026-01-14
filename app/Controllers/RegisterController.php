<?php

namespace App\Controllers;

use App\Controllers\BaseController;
// Maan lete hain aapne UserModel banaya hai
// use App\Models\UserModel; 

class RegisterController extends BaseController
{
    public function index()
    {
        return view('auth/register');
    }

    public function store()
    {
        // 1. Validation Rules
        $rules = [
            'name'       => 'required|alpha_space|min_length[3]', // alpha_space numbers allow nahi karta
            'email'      => 'required|valid_email|is_unique[users.email]',
            'phone'      => 'required|numeric|exact_length[10]',
            'university' => 'required',
            'password'   => 'required|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            // Agar validation fail hui toh wapas register page pe errors ke saath bhejega
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Data Preparation
        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
            'university' => $this->request->getPost('university'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT), // Encryption
        ];

        // 3. Save to Database (Baad mein use karne ke liye line uncomment karein)
        // $model = new UserModel();
        // $model->save($data);

        return redirect()->to('auth/login')->with('success', 'Registration Successful! Please Login.');
    }
}