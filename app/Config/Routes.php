<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('auth/logout', 'Auth::logout');

// Passenger Public View (No Login Required)
$routes->get('passenger', 'Passenger::index');
$routes->get('passenger/getLiveStats', 'Passenger::getLiveStats');

// RFID Scanner Terminal (Hardware Interface)
$routes->get('terminal', 'RfidScanner::index');
$routes->post('rfidScanner/processTap', 'RfidScanner::processTap');

// Admin Routes
$routes->group('admin', function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('manageDrivers', 'Admin::manageDrivers');
    $routes->post('saveDriver', 'Admin::saveDriver');
    $routes->get('deleteDriver/(:num)', 'Admin::deleteDriver/$1');
    $routes->get('editDriver/(:num)', 'Admin::editDriver/$1');
    $routes->post('updateDriver/(:num)', 'Admin::updateDriver/$1');
    $routes->get('manageUnits', 'Admin::manageUnits');
    $routes->get('addDriver', 'Admin::addDriver');

    // Excel Import
    $routes->post('importDrivers', 'ImportController::importDrivers');

    $routes->post('deleteAllDrivers', 'Admin::deleteAllDrivers');

    $routes->get('rfidActivity', 'Admin::rfidActivity');
});

// Reports Routes
$routes->group('reports', function($routes) {
    $routes->get('/', 'Reports::index');
    $routes->get('compliance', 'Reports::compliance');
    $routes->get('getDriverTaps/(:num)/(:any)', 'Reports::getDriverTaps/$1/$2');
});

// Add this line to Routes.php - for the AJAX endpoint to fetch authorized drivers
$routes->get('admin/getAuthorizedDriversList/(:num)', 'Admin::getAuthorizedDriversList/$1');

$routes->post('rfidScanner/previewTap', 'RfidScanner::previewTap');

$routes->post('saveViolation', 'Admin::saveViolation');
$routes->get('violatorsReport', 'Admin::violatorsReport');
$routes->post('admin/saveViolation', 'Admin::saveViolation');
$routes->get('admin/violatorsReport', 'Admin::violatorsReport');

// Driver Portal
$routes->get('driver/login', 'Auth::driverLogin');
$routes->post('driver/loginProcess', 'Auth::driverLoginProcess');
$routes->get('auth/driverLogout', 'Auth::driverLogout');
$routes->get('driver/queue', 'Driver::queue');
$routes->get('driver/getLiveQueue', 'Driver::getLiveQueue');

// Exit Terminal Routes
$routes->post('rfidScanner/processMainExit',     'RfidScanner::processMainExit');
$routes->post('rfidScanner/processTerminalExit', 'RfidScanner::processTerminalExit');
$routes->post('rfidScanner/processQueueExit',    'RfidScanner::processQueueExit');

$routes->get('terminal/main-exit',     'RfidScanner::mainExit');
$routes->get('terminal/terminal-exit', 'RfidScanner::terminalExit');
$routes->get('terminal/queue-exit',    'RfidScanner::queueExit');