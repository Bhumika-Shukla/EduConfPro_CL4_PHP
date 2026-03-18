<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class FacultyController extends BaseController {

    public function index() {
        $db = \Config\Database::connect();
        
        // Data fetch logic with specific aliases for your view
        $data['faculties'] = $db->table('faculties')
            ->select('faculties.id as faculty_id, users.username, users.email, faculties.department, faculties.mobile')
            ->join('users', 'users.id = faculties.user_id')
            ->get()->getResultArray();

        // FIX: Yahan 'faculty_list' hona chahiye kyunki aapki file ka naam wahi hai
        return view('admin/faculty_list', $data); 
    }

    public function delete($id) {
        $db = \Config\Database::connect();
        
        // Faculty aur uska user_id check karna
        $faculty = $db->table('faculties')->where('id', $id)->get()->getRow();
        
        if ($faculty) {
            $db->transStart();
            // Dono tables (users aur faculties) se data delete hoga
            $db->table('users')->where('id', $faculty->user_id)->delete();
            $db->table('faculties')->where('id', $id)->delete();
            $db->transComplete();

            if ($db->transStatus() === FALSE) {
                return redirect()->back()->with('error', 'Something went wrong while deleting.');
            }

            return redirect()->back()->with('success', 'Faculty removed successfully!');
        }

        return redirect()->back()->with('error', 'Faculty not found!');
    }
}