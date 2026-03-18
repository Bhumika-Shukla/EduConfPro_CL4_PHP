<?php
namespace App\Controllers\Faculty;

use App\Controllers\BaseController;

class EventsController extends BaseController {
    protected $db;

    public function __construct() {
        $this->db = \Config\Database::connect();
    }

    // Is function ko dhyan se dekhiye, ye ab category_details view load karega
    public function index($category = null) {
        $builder = $this->db->table('events');
        $builder->where('faculty_id', session()->get('user_id'));

        if ($category) {
            // Agar category URL mein hai (e.g., conference)
            $catName = ucwords(str_replace('-', ' ', $category));
            $builder->where('category', $catName);
            $data['category_name'] = $catName;
            $data['is_filtered'] = true;
            
            $data['events'] = $builder->orderBy('id', 'DESC')->get()->getResult();
            // Yahan hum aapki banayi hui file load kar rahe hain
            return view('faculty/category_details', $data); 
        } else {
            // Default page agar koi category select nahi hai
            $data['category_name'] = "All Events";
            $data['is_filtered'] = false;
            $data['events'] = $builder->orderBy('id', 'DESC')->get()->getResult();
            return view('faculty/events', $data);
        }
    }

    // Edit function jo aapka 404 error de raha tha
    public function edit_event($id) {
        $event = $this->db->table('events')
                          ->where('id', $id)
                          ->where('faculty_id', session()->get('user_id'))
                          ->get()->getRow();

        if (!$event) {
            return redirect()->to(base_url('faculty/dashboard'))->with('error', 'Event not found');
        }

        $data['event'] = $event;
        return view('faculty/edit_event', $data);
    }

    public function event_details($id) {
        $event = $this->db->table('events')
                          ->where('id', $id)
                          ->where('faculty_id', session()->get('user_id'))
                          ->get()->getRow();

        if (!$event) return redirect()->back();

        $data['event'] = $event;
        return view('faculty/event_details', $data);
    }

    public function save_event() {
        $file = $this->request->getFile('event_image');
        $newName = "";
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/events', $newName);
        }

        $rawCategory = $this->request->getPost('category');
        $formattedCategory = ucwords(str_replace('-', ' ', $rawCategory));

        $data = [
            'faculty_id'   => session()->get('user_id'), 
            'category'     => $formattedCategory,
            'event_name'   => $this->request->getPost('event_name'),
            'event_date'   => $this->request->getPost('event_date'),
            'event_time'   => $this->request->getPost('event_time'),
            'admin_status' => 'PENDING', 
            'payment_type' => $this->request->getPost('payment_type'),
            'details'      => $this->request->getPost('details'),
            'event_image'  => $newName 
        ];

        $this->db->table('events')->insert($data);
        $slug = strtolower(str_replace(' ', '-', $formattedCategory));
        return redirect()->to(base_url('faculty/category/'.$slug))->with('status', 'Event Successfully Created!');
    }

    public function delete_event($id) {
        $this->db->table('events')->where('id', $id)->delete();
        return redirect()->back()->with('status', 'Event Deleted.');
    }
}