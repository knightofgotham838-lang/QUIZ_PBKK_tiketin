<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Routes
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication Routes
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');

// Customer Routes
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('payments', 'PaymentController::store');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::downloadPdf/$1');
});

// Ticket Officer Routes (QR Validation)
$routes->group('officer', ['filter' => 'role:super_admin,event_organizer,ticket_officer'], static function ($routes) {
    $routes->get('scanner', 'ValidationController::index');
    $routes->post('validate-qr', 'ValidationController::validateQr');
});

// Admin & Event Organizer Routes
$routes->group('admin', ['filter' => 'role:super_admin,event_organizer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // User Management (Super Admin only)
    $routes->group('users', ['filter' => 'role:super_admin'], static function ($routes) {
        $routes->get('/', 'DashboardController::users');
        $routes->post('toggle-status/(:num)', 'DashboardController::toggleUserStatus/$1');
    });

    // Event & Ticket Management
    $routes->get('events', 'EventController::adminIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->put('events/(:num)', 'EventController::update/$1');
    $routes->delete('events/(:num)', 'EventController::delete/$1');

    $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
    $routes->post('events/(:num)/tickets', 'TicketController::store/$1');
    $routes->put('tickets/(:num)', 'TicketController::update/$1');

    // Bookings, Payments, Reports
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export-pdf', 'ReportController::exportPdf');
    $routes->get('reports/export-excel', 'ReportController::exportExcel');
});

// Payment Gateway Webhook (verifikasi signature dilakukan di PaymentService)
$routes->post('webhooks/payment', 'PaymentController::webhook');
