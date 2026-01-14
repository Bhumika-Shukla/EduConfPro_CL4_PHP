<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Ye line aapke naye design wale home.php ko load karegi
        return view('user/home'); 
    
    }

    public function event_list()
{
    // Ye file app/Views/user/event_list.php load karegi
    return view('user/event_list');
}
}