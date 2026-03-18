<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Counts Fix
        $data['total_faculty'] = $db->tableExists('faculties') ? $db->table('faculties')->countAllResults() : 0;
        $data['active_students'] = $db->tableExists('users') ? $db->table('users')->where('role', 'student')->countAllResults() : 0;
        $data['approved_events'] = $db->tableExists('events') ? $db->table('events')->where('status', 'approved')->countAllResults() : 0;
        $data['pending_approvals'] = $db->tableExists('events') ? $db->table('events')->where('status', 'pending')->countAllResults() : 0;

        // 2. Faculty List (Joining users and faculties)
        if ($db->tableExists('faculties') && $db->tableExists('users')) {
            $data['faculty_list'] = $db->table('faculties')
                ->select('users.username, users.email, faculties.department, faculties.mobile')
                ->join('users', 'users.id = faculties.user_id')
                ->get()->getResultArray();
        } else {
            $data['faculty_list'] = [];
        }

        // 3. Approved Events List (Using faculty_id for Join)
        if ($db->tableExists('events')) {
            $data['approved_list'] = $db->table('events')
                ->select('events.*, users.username as faculty_name')
                ->join('users', 'users.id = events.faculty_id', 'left')
                ->where('events.status', 'approved')
                ->get()->getResultArray();
        } else {
            $data['approved_list'] = [];
        }

        // 4. Pending Events List (Using faculty_id for Join)
        if ($db->tableExists('events')) {
            $data['pending_list'] = $db->table('events')
                ->select('events.*, users.username as faculty_name')
                ->join('users', 'users.id = events.faculty_id', 'left')
                ->where('events.status', 'pending')
                ->get()->getResultArray();
        } else {
            $data['pending_list'] = [];
        }

        // 5. Student List
        $data['student_list'] = $db->tableExists('users') 
            ? $db->table('users')->where('role', 'student')->get()->getResultArray() 
            : [];

        return view('admin/dashboard', $data);
    }
}