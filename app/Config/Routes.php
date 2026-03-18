<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('LoginController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// --- 1. Public Landing Page ---
$routes->get('/', 'User\HomeController::index');

// --- 2. Public User Group ---
$routes->group('user', ['namespace' => 'App\Controllers\User'], function($routes) {
    $routes->get('event_list', 'HomeController::event_list');
    $routes->get('about', 'HomeController::about');
    $routes->get('contact', 'HomeController::contact');
});

// --- 3. Authentication Group (General Login/Forgot Password) ---
$routes->group('auth', function($routes) {
    $routes->get('login', 'LoginController::index'); 
    $routes->post('doLogin', 'LoginController::doLogin'); 
    $routes->get('register', 'RegisterController::index');
    $routes->post('doRegister', 'RegisterController::doRegister');
    
    // AJAX Email Duplicate Check Route
    $routes->get('checkEmail', 'RegisterController::checkEmail');
    
    $routes->get('logout', 'LogoutController::index'); 
    
    // Forgot Password Flow (User/Faculty/Student)
    $routes->get('forgot-password', 'LoginController::forgotPassword');
    $routes->post('verify-security', 'LoginController::verifySecurity');
    $routes->post('reset-password', 'LoginController::resetPassword');
});

// --- 4. Admin Group ---
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('login', 'AuthController::index'); 
    $routes->post('login', 'AuthController::authenticate'); 
    $routes->post('authenticate', 'AuthController::authenticate'); 
    $routes->get('logout', 'AuthController::logout');
    $routes->get('dashboard', 'DashboardController::index');

    // Admin Forgot Password Logic
    $routes->get('forgot-init', 'AuthController::forgotInit');
    $routes->post('verify-reset-email', 'AuthController::verifyResetEmail');
    $routes->post('process-reset', 'AuthController::processReset');

    $routes->get('forgot-password', '\App\Controllers\LoginController::forgotPassword');
    
    $routes->get('profile', 'ProfileController::index');
    $routes->post('update-profile', 'ProfileController::update');
    $routes->post('change-password', 'ProfileController::changePassword');
    
    // Faculty Management
    $routes->get('faculty-management', 'FacultyController::index'); 
    $routes->get('delete-faculty/(:num)', 'FacultyController::delete/$1');

    // Event Management & Approvals
    $routes->get('event-management', 'EventsController::index');
    $routes->get('event-approvals', 'EventsController::approvals');
    $routes->get('approve-event/(:num)', 'EventsController::approve/$1');
    $routes->get('reject-event/(:num)', 'EventsController::reject/$1');
    
    $routes->get('settings', 'SettingsController::index');
});

// --- 5. Faculty Group ---
$routes->group('faculty', ['namespace' => 'App\Controllers\Faculty'], function($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('events', 'EventsController::index'); 
    $routes->get('category/(:any)', 'EventsController::index/$1'); 
    $routes->get('event_details/(:num)', 'EventsController::event_details/$1');
    $routes->post('save_event', 'EventsController::save_event');
    $routes->get('edit_event/(:num)', 'EventsController::edit_event/$1'); 
    $routes->post('update_event/(:num)', 'EventsController::update_event/$1'); 
    $routes->get('delete_event/(:num)', 'EventsController::delete_event/$1');
    $routes->get('attendance', 'AttendanceController::index');
    $routes->get('feedback', 'FeedbackController::index');
    $routes->get('certificates', 'CertificateController::index');
    $routes->post('certificate/publish', 'CertificateController::publish');
    
    // Profile Routes - Linked to ProfileController.php
    $routes->get('profile', 'ProfileController::index'); 
    $routes->post('update-profile', 'ProfileController::updateProfile'); 
    $routes->post('update-password', 'ProfileController::updatePassword'); 
});

// --- 6. Student Group ---
$routes->group('student', ['namespace' => 'App\Controllers\Student'], function($routes) {
    $routes->get('dashboard', 'EventController::index');
    $routes->get('event', 'EventController::event_list');
    $routes->get('event_register', 'EventController::my_registrations');
    $routes->get('event_register/(:num)', 'EventController::my_registrations/$1'); 
    $routes->post('submit_event', 'EventController::submit_event');
    $routes->get('certificates', 'CertificateController::index');
    
    // Category dynamic routes
    $routes->get('(:any)_list', 'EventController::list_by_category/$1');
});