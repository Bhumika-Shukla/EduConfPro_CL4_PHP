<?php 

namespace App\Controllers\Faculty; // Namespace namespace correct karein
use App\Controllers\BaseController;
use App\Models\EventModel;

class FacultyController extends BaseController {

    // 1. Show Main Events Page (Grid of Categories)
    public function index() {
        return view('faculty/events'); // Aapka provide kiya hua HTML view
    }

    // 2. Dashboard Stats
    public function dashboard() {
        $db = \Config\Database::connect();
        $data['total_students'] = $db->table('registrations')->countAll();
        $data['upcoming_events'] = $db->table('events')->where('status', 'upcoming')->countAllResults();
        
        $data['recent_registrations'] = $db->table('registrations')
                                          ->orderBy('id', 'DESC')
                                          ->limit(5)
                                          ->get()->getResult();
        return view('faculty/dashboard', $data);
    }

    // 3. Category Wise Filter (Yeh wahi logic hai jo aapne pucha)
    public function category($slug) {
        $db = \Config\Database::connect();
        $category_name = str_replace('-', ' ', $slug);

        $data['events'] = $db->table('events')
                             ->where('category', $category_name)
                             ->orderBy('id', 'DESC')
                             ->get()
                             ->getResult();

        $data['category_name'] = ucwords($category_name);
        
        // Yeh wahi view return karega jisme table hai
        return view('faculty/events', $data); 
    }

    // 4. Save New Event
    public function save_event() {
        $model = new EventModel(); 
        $file = $this->request->getFile('event_image');
        $imgName = "";
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imgName = $file->getRandomName();
            $file->move('uploads/events/', $imgName);
        }

        $data = [
            'category'     => $this->request->getPost('category'),
            'event_name'   => $this->request->getPost('event_name'),
            'status'       => $this->request->getPost('status'),
            'payment_type' => $this->request->getPost('payment_type'),
            'amount'       => $this->request->getPost('amount') ?: 0,
            'event_date'   => $this->request->getPost('event_date'),
            'event_time'   => $this->request->getPost('event_time'),
            'event_image'  => $imgName,
            'details'      => $this->request->getPost('details'),
            'admin_status' => 'pending', 
        ];

        $model->insert($data);
        return redirect()->to(base_url('faculty/events'))->with('status', 'Event launched and sent for approval!');
    }

    // 5. Delete Event
    public function delete_event($id) {
        $model = new EventModel();
        $model->delete($id);
        return redirect()->back()->with('status', 'Event deleted successfully!');
    }

    // Baki methods (Empty for now)
    public function attendance() { return view('faculty/attendance'); }
    public function feedback() { return view('faculty/feedback'); }
    public function certificates() { return view('faculty/certificates'); }
}