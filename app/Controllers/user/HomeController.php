<?php

namespace App\Controllers\User;
use App\Controllers\BaseController;

class HomeController extends BaseController {
    
    public function index() {
        return view('user/home');
    }

    public function dashboard() {
        // Ensure file is: app/Views/user_panel/dashboard.php
        return view('student_panel/dashboard');
    }

    public function explore_events() {
        // Ensure file is: app/Views/user_panel/explore_events.php
        return view('student_panel/explore_events');
    }

    public function profile() {
        return view('student_panel/profile_settings');
    }
}