<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;

class EventController extends BaseController {
    
    public function submit_registration() {
        $session = session();
        $db = \Config\Database::connect();
        
        $amount = $this->request->getPost('amount');
        
        $data = [
            'student_id'    => $session->get('user_id'),
            'event_id'      => $this->request->getPost('event_id'),
            'student_name'  => $session->get('username'),
            'student_email' => $session->get('email'),
            'amount'        => $amount,
            'status'        => ($amount > 0) ? 'pending' : 'approved',
            'created_at'    => date('Y-m-d H:i:s')
        ];

        // Agar paid event hai to Transaction ID add karein
        if ($amount > 0) {
            $data['transaction_id'] = $this->request->getPost('transaction_id');
        } else {
            $data['transaction_id'] = 'FREE';
        }

        if ($db->table('registrations')->insert($data)) {
            return redirect()->to(base_url('student/dashboard'))->with('success', 'Registered successfully!');
        } else {
            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }
}