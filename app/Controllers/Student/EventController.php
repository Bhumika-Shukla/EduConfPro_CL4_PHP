<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;

class EventController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Student Dashboard
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to(base_url('auth/login'));

        $data['title'] = "Student Dashboard";
        
        $data['total_registrations'] = $this->db->table('registrations')->where('user_id', $userId)->countAllResults();
        $data['certificates_count'] = $this->db->table('certificates')->where('user_id', $userId)->countAllResults(); 
        $data['upcoming_count'] = $this->db->table('events')->where('event_date >=', date('Y-m-d'))->countAllResults();
        $data['completed_count'] = $this->db->table('registrations')->where(['user_id' => $userId, 'status' => 'approved'])->countAllResults();

        $data['recommended_events'] = $this->db->table('events')->orderBy('id', 'DESC')->limit(3)->get()->getResultArray();

        return view('student/dashboard', $data);
    }

    // FIXED: Route 'student/event' needs this method
    public function event_list()
    {
        $data['title'] = "All Events";
        $data['events'] = $this->db->table('events')->where('event_date >=', date('Y-m-d'))->get()->getResultArray();
        return view('student/event', $data);
    }

    // My Registrations Page
    public function my_registrations($event_id = null)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to(base_url('auth/login'));

        $data['event'] = null;
        if ($event_id) {
            $data['event'] = $this->db->table('events')->where('id', $event_id)->get()->getRowArray();
        }

        $data['history'] = $this->db->table('registrations as r')
            ->select('r.*, e.event_name, e.amount as event_amount')
            ->join('events as e', 'e.id = r.event_id', 'left')
            ->where('r.user_id', $userId)
            ->orderBy('r.id', 'DESC')
            ->get()->getResultArray();

        return view('student/event_register', $data);
    }

    // Cate// Category Filter Method (for dynamic routes like technical_list)
    public function list_by_category($category)
    {
        $data['title'] = ucfirst($category) . " Events";
        
        // ERROR FIX: Variable pass karna zaroori hai jo view mang raha hai
        $data['category_name'] = ucfirst($category); 
        
        $data['events'] = $this->db->table('events')
                                   ->where('category', $category)
                                   ->get()->getResultArray();
                                   
        return view('student/category_events', $data);
    }
    // Form Submission
    public function submit_event()
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to(base_url('student/event'));
        }

        $userId = session()->get('user_id');
        $userName = session()->get('username');
        $eventAmount = $this->request->getPost('amount');
        
        $insertData = [
            'user_id'       => $userId,
            'event_id'      => $this->request->getPost('event_id'),
            'student_name'  => $userName,
            'student_email' => session()->get('email'),
            'student_roll'  => $this->request->getPost('student_roll'),
            'phone'         => $this->request->getPost('phone'),
            'amount'        => $eventAmount,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        if ($eventAmount > 0) {
            $insertData['transaction_id'] = $this->request->getPost('transaction_id');
            $insertData['status'] = 'pending';
        } else {
            $insertData['transaction_id'] = 'FREE_EVENT';
            $insertData['status'] = 'approved'; 
        }

        if ($this->db->table('registrations')->insert($insertData)) {
            return redirect()->to(base_url('student/event_register'))->with('success', 'Registration Successful!');
        } else {
            return redirect()->back()->with('error', 'Unable to register.');
        }
    }
}