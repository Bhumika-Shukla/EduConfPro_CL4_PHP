<?php 
namespace App\Controllers\Faculty;
use App\Controllers\BaseController;
use CodeIgniter\Database\Config;

class FeedbackController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        // Database se saara feedback le kar aa rahe hain
        $query = $db->query("SELECT * FROM feedback ORDER BY id DESC");
        $data['feedbacks'] = $query->getResult();

        return view('faculty/feedback', $data);
    }
}