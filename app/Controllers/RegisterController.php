<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\StudentModel;
use App\Models\FacultyModel;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('auth/register'); 
    }

    // --- AJAX Check ke liye ---
    public function checkEmail()
    {
        $email = $this->request->getGet('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();
        
        return $this->response->setJSON(['exists' => ($user ? true : false)]);
    }

    public function doRegister() 
    {
        // 1. Server-side Validation
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'full_name' => 'required',
            'mobile' => 'required|exact_length[10]',
        ], [
            'email' => [
                'is_unique' => 'This email is already registered with us.'
            ]
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $userModel = new UserModel();
        $studentModel = new StudentModel();
        $facultyModel = new FacultyModel();

        $role = $this->request->getPost('role');
        $course_dept = $this->request->getPost('course_dept'); 
        $fullName = $this->request->getPost('full_name');
        $mobileNumber = $this->request->getPost('mobile');
        $email = $this->request->getPost('email');

        // Main User Data
        $userData = [
            'username' => $fullName,
            'email'    => $email,
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $role,
            'course'   => $course_dept 
        ];

        try {
            if ($userModel->insert($userData)) {
                $newUserId = $userModel->getInsertID(); 

                if ($role == 'student') {
                    $studentModel->insert([
                        'user_id'    => $newUserId,
                        'full_name'  => $fullName,
                        'phone'      => $mobileNumber,
                        'gender'     => $this->request->getPost('gender'),
                        'student_id' => $this->request->getPost('id_number'),
                        'college'    => $this->request->getPost('college'),
                        'course'     => $course_dept,
                        'year_sem'   => $this->request->getPost('year_exp')
                    ]);
                } else {
                    $facultyModel->insert([
                        'user_id'     => $newUserId,
                        'full_name'   => $fullName,
                        'email'       => $email,
                        'phone'       => $mobileNumber,
                        'department'  => $course_dept,
                        'designation' => $this->request->getPost('year_exp'),
                        'employee_id' => $this->request->getPost('id_number')
                    ]);
                }
                return redirect()->to(base_url('auth/login'))->with('success', 'Registration Successful! Please login.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Database Error: ' . $e->getMessage());
        }

        return redirect()->back()->withInput()->with('error', 'Registration Failed.');
    }
}