<?php
namespace App\Controllers\Student;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    
    public function index() {
        $session = session();
        $db = \Config\Database::connect();
        $userId = $session->get('user_id');

        if (!$userId) return redirect()->to(base_url('auth/login'));

        // Reset any previous query cache
        $db->resetDataCache();

        $data['title'] = "Student Dashboard";
        
        // Stats using user_id
        $data['total_registrations'] = $db->table('registrations')
                                          ->where('user_id', $userId)
                                          ->countAllResults();
        
        // Participation History
        $data['history'] = $db->table('registrations as r')
                               ->select('r.*, e.event_name, e.event_date')
                               ->join('events as e', 'e.id = r.event_id')
                               ->where('r.user_id', $userId)
                               ->orderBy('r.id', 'DESC')
                               ->get()->getResultArray();

        return view('student/dashboard', $data);
    }

    public function submit_event() {
        $session = session();
        $db = \Config\Database::connect();
        
        if (!$session->get('user_id')) return redirect()->to(base_url('auth/login'));

        $amount = (float)$this->request->getPost('amount');
        
        $insertData = [
            'user_id'        => $session->get('user_id'),
            'event_id'       => $this->request->getPost('event_id'),
            'student_name'   => $session->get('username'),
            'student_email'  => $session->get('email'),
            'student_roll'   => $this->request->getPost('student_roll'),
            'phone'          => $this->request->getPost('phone'),
            'amount'         => $amount,
            'transaction_id' => $this->request->getPost('transaction_id') ?: 'FREE',
            'status'         => ($amount > 0) ? 'pending' : 'approved',
            'created_at'     => date('Y-m-d H:i:s')
        ];

        if ($db->table('registrations')->insert($insertData)) {
            return redirect()->to(base_url('student/dashboard'))->with('success', 'Registration Successful!');
        } else {
            return redirect()->back()->with('error', 'Failed to register.');
        }
    }
}