<?php
namespace App\Controllers\Faculty;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        
        // 1. Total Registrations Count
        $data['total_students'] = $db->table('registrations')->countAllResults();

        // 2. Upcoming Events Count
        $data['upcoming_events'] = $db->table('events')->where('status', 'upcoming')->countAllResults();

        // 3. Average Attendance Calculation
        $totalAttendance = $db->table('attendance')->countAllResults();
        $presentCount = $db->table('attendance')->where('status', 'Present')->countAllResults();
        $data['avg_attendance'] = ($totalAttendance > 0) ? round(($presentCount / $totalAttendance) * 100) : 0;

        // 4. Recent Events (Top 5)
        $data['recent_events'] = $db->table('events')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()->getResult();

        // 5. New Registrations (Using columns from registrations table)
        $data['recent_registrations'] = $db->table('registrations')
            ->select('student_name, student_email, created_at')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()->getResult();

        return view('faculty/dashboard', $data);
    }
}