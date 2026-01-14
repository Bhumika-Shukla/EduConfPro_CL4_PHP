<?php

namespace App\Controllers\User;
use App\Controllers\BaseController;

class EventController extends BaseController {

    public function my_events() {
        $data['title'] = "My Registered Events";
        // Ensure file exists at: app/Views/user_panel/my_events.php
        return view('user_panel/my_events', $data);
    }

    public function certificates() {
    // Ye line tabhi kaam karegi jab file ka naam exactly 'certificates.php' hoga
    return view('user_panel/certificates');
    }

    public function about() {
        return view('user/about');
    }

    // Category Pages
    public function event_list() { return view('user/event_list'); }
    public function conference_list() { return view('user/conference_list'); }
    public function workshop_list() { return view('user/workshop_list'); }
    public function webinar_list() { return view('user/webinar_list'); }
    public function seminar_list() { return view('user/seminar_list'); }
    public function tech_summit_list() { return view('user/tech-summit_list'); }

    public function event_register($id = null) {
        return view('user/event_register', ['id' => $id]);
    }
}