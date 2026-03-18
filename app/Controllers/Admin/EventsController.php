<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class EventsController extends BaseController {
    
    // Pending requests dikhane ke liye
    public function approvals() {
        $db = \Config\Database::connect();
        
        $data['pending_requests'] = $db->table('events')
            ->select('events.*, users.username as faculty_name, users.email as faculty_email')
            ->join('faculties', 'faculties.id = events.faculty_id', 'left')
            ->join('users', 'users.id = faculties.user_id', 'left')
            ->where('events.status', 'pending')
            ->get()->getResultArray();

        return view('admin/event_approvals', $data); 
    }

    // Approve Button Action
    public function approve($id) {
        $db = \Config\Database::connect();
        $db->table('events')->where('id', $id)->update(['status' => 'approved']);
        return redirect()->to(base_url('admin/event-approvals'))->with('success', 'Event Approved!');
    }

    // Reject Button Action
    public function reject($id) {
        $db = \Config\Database::connect();
        $db->table('events')->where('id', $id)->update(['status' => 'rejected']);
        return redirect()->to(base_url('admin/event-approvals'))->with('error', 'Event Rejected.');
    }

    // All Events List
    public function index() {
        $db = \Config\Database::connect();
        $data['all_events'] = $db->table('events')
            ->select('events.*, users.username as faculty_name')
            ->join('faculties', 'faculties.id = events.faculty_id', 'left')
            ->join('users', 'users.id = faculties.user_id', 'left')
            ->orderBy('events.created_at', 'DESC')
            ->get()->getResultArray();

        return view('admin/event_list', $data); 
    }
}