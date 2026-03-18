<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;

class HomeController extends BaseController 
{
    public function index() 
    {
        $db = \Config\Database::connect();
        
        // Fetching only APPROVED events to show on landing page
        $data['featured_events'] = $db->table('events')
                                      ->where('status', 'approved') 
                                      ->orderBy('id', 'DESC')
                                      ->limit(6)
                                      ->get()->getResult();

        return view('user/home', $data);
    }

    public function event_list() 
    {
        $db = \Config\Database::connect();
        
        // List only approved events for the public
        $data['events'] = $db->table('events')
                             ->where('status', 'approved')
                             ->orderBy('event_date', 'ASC')
                             ->get()->getResult();

        return view('user/event_list', $data);
    }

    public function about() 
    {
        return view('user/about');
    }

    public function contact() 
    {
        return view('user/contact');
    }
}