<?php

namespace App\Controllers\Faculty;

use App\Controllers\BaseController;

class AttendanceController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $faculty_id = session()->get('user_id');

        // Records fetch karna (Latest records pehle dikhenge)
        $data['records'] = $db->table('attendance')
                             ->where('faculty_id', $faculty_id)
                             ->orderBy('attendance_date', 'DESC')
                             ->orderBy('id', 'DESC')
                             ->get()
                             ->getResult();
        
        // Dashboard Stats calculation
        $data['total']   = $db->table('attendance')->where('faculty_id', $faculty_id)->countAllResults();
        $data['present'] = $db->table('attendance')->where(['faculty_id' => $faculty_id, 'status' => 'Present'])->countAllResults();
        $data['absent']  = $db->table('attendance')->where(['faculty_id' => $faculty_id, 'status' => 'Absent'])->countAllResults();

        return view('faculty/attendance', $data);
    }

    // mark_attendance method
public function mark_attendance()
{
    $db = \Config\Database::connect();
    // JOIN ko student_profiles table ke saath hi rakhein (jo humne Step 1 mein banayi)
    $data['students'] = $db->table('users')
                           ->select('users.id, users.username, student_profiles.course, student_profiles.student_id as admission_no')
                           ->join('student_profiles', 'student_profiles.user_id = users.id', 'left')
                           ->where('users.role', 'student')
                           ->get()
                           ->getResult();

    return view('faculty/mark_attendance', $data); 
}

    public function save_attendance()
{
    $db = \Config\Database::connect();
    $faculty_id = session()->get('user_id');
    $student_ids = $this->request->getPost('student_ids');
    $status_data = $this->request->getPost('status');

    if ($student_ids) {
        foreach ($student_ids as $id) {
            // Hum seedha 'users' table se student ka data le rahe hain
            $studentData = $db->table('users')
                ->select('username, course') 
                ->where('id', $id)
                ->get()
                ->getRow();

            if ($studentData) {
                // Agar course 'Not Assigned' hai toh 'General' ya koi default value save karein
                $finalCourse = ($studentData->course == 'Not Assigned') ? 'B.Tech CS' : $studentData->course;

                $db->table('attendance')->insert([
                    'student_name'    => $studentData->username,
                    'admission_no'    => $id, // Aapki table mein admission_no ID hi hai
                    'status'          => $status_data[$id],
                    'attendance_date' => date('Y-m-d'),
                    'faculty_id'      => $faculty_id,
                    'class_name'      => $finalCourse 
                ]);
            }
        }
        return redirect()->to(base_url('faculty/attendance'))->with('success', 'Attendance Saved!');
    }

        
        return redirect()->back()->with('error', 'No students selected.');
    }

    public function update_attendance()
    {
        $db = \Config\Database::connect();
        $id = $this->request->getPost('attendance_id');
        $status = $this->request->getPost('status');

        if ($id) {
            $db->table('attendance')
               ->where('id', $id)
               ->update(['status' => $status]);

            return redirect()->to(base_url('faculty/attendance'))->with('success', 'Status updated successfully!');
        }
        return redirect()->back()->with('error', 'Update failed.');
    }
}