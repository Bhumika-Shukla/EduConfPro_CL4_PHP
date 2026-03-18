<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class SettingsController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        // Database se settings fetch kar rahe hain (Humesha ID 1 wali row check karenge)
        $data['settings'] = $db->table('system_settings')->where('id', 1)->get()->getRowArray();

        return view('admin/settings', $data);
    }

    public function update()
    {
        $db = \Config\Database::connect();
        
        // Form se data receive karna
        $data = [
            'university_name' => $this->request->getPost('university_name'),
            'admin_email'     => $this->request->getPost('admin_email'),
        ];

        // Database mein update karna (ID 1 fix rahegi taaki ek hi settings row rahe)
        $db->table('system_settings')->where('id', 1)->update($data);

        return redirect()->to(base_url('admin/settings'))->with('success', 'Settings updated successfully!');
    }
}