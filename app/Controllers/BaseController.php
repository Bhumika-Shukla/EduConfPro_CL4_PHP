<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * Helpers loaded for URL, Forms, and Sessions.
     */
    protected $helpers = ['url', 'form', 'session'];

    /**
     * Creation of dynamic property is deprecated in PHP 8.2, 
     * so we declare the session property here.
     */
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line - Fixed the double $request error here
        parent::initController($request, $response, $logger);

        // Preload session service
        $this->session = \Config\Services::session();
    }
}