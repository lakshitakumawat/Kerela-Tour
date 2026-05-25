<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth routes
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginPost');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registerPost');
$routes->get('/logout', 'Auth::logout');
$routes->get('/forgot-password', 'Auth::forgotPassword');
$routes->post('/forgot-password', 'Auth::forgotPasswordPost');
$routes->get('/reset-password/(:alphanum)', 'Auth::resetPassword/$1');
$routes->post('/reset-password/(:alphanum)', 'Auth::resetPasswordPost/$1');

// User routes
$routes->get('/user/dashboard', 'User::dashboard');
$routes->get('/user/book/(:num)', 'User::book/$1');
$routes->post('/user/book/(:num)', 'User::bookPost/$1');
$routes->get('/user/cancel/(:num)', 'User::cancelBooking/$1');
$routes->get('/user/profile', 'User::profile');
$routes->post('/user/profile', 'User::updateProfile');

// Admin routes
$routes->get('/admin/login', 'Admin::login');
$routes->post('/admin/login', 'Admin::loginPost');
$routes->get('/admin/logout', 'Admin::logout');
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/packages', 'Admin::packages');
$routes->get('/admin/add-package', 'Admin::addPackage');
$routes->post('/admin/add-package', 'Admin::addPackagePost');
$routes->get('/admin/edit-package/(:num)', 'Admin::editPackage/$1');
$routes->post('/admin/edit-package/(:num)', 'Admin::editPackagePost/$1');
$routes->get('/admin/delete-package/(:num)', 'Admin::deletePackage/$1');
$routes->get('/admin/bookings', 'Admin::bookings');
$routes->post('/admin/update-status/(:num)', 'Admin::updateBookingStatus/$1');
$routes->get('/admin/users', 'Admin::users');

// Analytics routes
$routes->get('/admin/analytics',          'AnalyticsController::dashboard');
$routes->get('/admin/analytics/overview', 'AnalyticsController::overview');
$routes->get('/admin/analytics/chart',    'AnalyticsController::trafficChart');
$routes->get('/admin/analytics/sources',  'AnalyticsController::sources');
$routes->get('/admin/analytics/devices',  'AnalyticsController::devices');
$routes->get('/admin/analytics/pages',    'AnalyticsController::topPages');
$routes->get('/admin/analytics/realtime', 'AnalyticsController::realtime');
$routes->get('/admin/analytics/geography','AnalyticsController::geography');
$routes->get('/admin/analytics/recent',   'AnalyticsController::recentVisitors');
$routes->get('/admin/analytics/export',   'AnalyticsController::exportCsv');
$routes->post('/analytics/click',         'AnalyticsController::trackClick');
