<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\CertificateModel; // This line imports the model you just created

class CertificateController extends BaseController
{
    public function index()
    {
        $session = session();
        $model = new CertificateModel();

        // Ensure your login system saves the phone in the session
        $studentPhone = $session->get('phone'); 

        // Match the column name from your database (image_f7db98.jpg shows 'student_name')
        // If you want to filter by phone, make sure 'phone' exists in the certificates table
        $data['certificates'] = $model->where('student_name', $session->get('full_name'))->findAll();

        return view('student/certificates', $data);
    }
}