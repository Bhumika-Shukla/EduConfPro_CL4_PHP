<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null) {
        if (!session()->get('admin_isLoggedIn')) {
            return redirect()->to(base_url('admin/login'))->with('error', 'Please login first!');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}