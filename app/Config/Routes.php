<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'User\HomeController::index');

// Authentication
$routes->get('auth/login', 'User\Auth::login'); 
$routes->post('auth/doLogin', 'User\Auth::authenticate');
$routes->get('auth/logout', 'User\Auth::logout');
$routes->get('auth/register', 'User\Auth::register'); 
$routes->post('auth/doRegister', 'User\Auth::doRegister'); 

// User Section
$routes->group('user', ['namespace' => 'App\Controllers\User'], function($routes) {
    // HomeController Methods
    $routes->get('dashboard', 'HomeController::dashboard'); 
    $routes->get('explore_events', 'HomeController::explore_events');
    $routes->get('profile', 'HomeController::profile');
    
    // EventController Methods
    $routes->get('my_events', 'EventController::my_events');         
    $routes->get('certificates', 'EventController::certificates');   
    $routes->get('about', 'EventController::about'); 
    
    // Category Routes
    $routes->get('event_list', 'EventController::event_list');
    $routes->get('conference_list', 'EventController::conference_list');
    $routes->get('workshop_list', 'EventController::workshop_list'); 
    $routes->get('webinar_list', 'EventController::webinar_list');
    $routes->get('seminar_list', 'EventController::seminar_list');
    $routes->get('tech-summit_list', 'EventController::tech_summit_list');

    $routes->get('event_register/(:num)', 'EventController::event_register/$1');
    $routes->post('submit_registration', 'EventController::submit_registration');
});