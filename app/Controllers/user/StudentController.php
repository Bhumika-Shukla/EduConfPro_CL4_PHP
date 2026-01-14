<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;

class StudentController extends BaseController {
    public function dashboard() {
        $data['active_page'] = 'dashboard';
        return view('student_panel/dashboard', $data);
    }
}