<?php

namespace App\Controllers\Faculty;

use App\Controllers\BaseController;
use App\Models\CertificateModel;

class CertificateController extends BaseController
{
    public function index()
    {
        return view('faculty/certificates');
    }

    public function generate()
    {
        $model = new CertificateModel();

        $data = [
            'student_name'  => $this->request->getPost('student_name'),
            'student_phone' => $this->request->getPost('student_phone'),
            'category'      => $this->request->getPost('category'),
            'issue_date'    => $this->request->getPost('issue_date'),
            'event_name'    => $this->request->getPost('event_name'),
            'description'   => $this->request->getPost('description'),
            'cert_id'       => 'ECP-' . strtoupper(substr(md5(time()), 0, 8)) // Generates a Unique ID
        ];

        if ($model->insert($data)) {
            return redirect()->to(base_url('faculty/certificates'))->with('success', 'Certificate Generated!');
        } else {
            return redirect()->back()->with('error', 'Failed to save certificate.');
        }
    }
}