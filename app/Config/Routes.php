<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Home::index');
$routes->get('/tyres', 'Home::tyres');
$routes->get('/services', 'Home::services');
$routes->get('/contact', 'Home::contact');
// $routes->get('/welcome', 'Home::index/$1');
// $routes->get('about', 'Home::about');
// $routes->get('download', 'Download::index');
// $routes->set


// ===== DASHBOARD =====
$routes->get('/', 'Dashboard::index');
$routes->get('/dashboard', 'Dashboard::index');


// ===== INVENTORY (TYRES) =====
$routes->get('/inventory', 'Inventory::index');
$routes->get('/inventory/add', 'Inventory::add');
$routes->post('/inventory/save', 'Inventory::save');
$routes->get('/inventory/edit/(:num)', 'Inventory::edit/$1');
$routes->post('/inventory/update/(:num)', 'Inventory::update/$1');
$routes->get('/inventory/delete/(:num)', 'Inventory::delete/$1');


// ===== SERVICES =====
$routes->get('/services', 'Services::index');
$routes->get('/services/add', 'Services::add');
$routes->post('/services/save', 'Services::save');
$routes->get('/services/edit/(:num)', 'Services::edit/$1');
$routes->post('/services/update/(:num)', 'Services::update/$1');
$routes->get('/services/delete/(:num)', 'Services::delete/$1');


// ===== BILLING / SALES =====
$routes->get('/billing', 'Sales::billing');
$routes->post('/billing/add-item', 'Sales::addItem');
$routes->post('/billing/remove-item', 'Sales::removeItem');
$routes->post('/billing/complete', 'Sales::completeSale');


// ===== REPORTS =====
$routes->get('/reports', 'Reports::index');
$routes->get('/reports/daily', 'Reports::daily');
$routes->get('/reports/monthly', 'Reports::monthly');


// ===== STOCK MANAGEMENT =====
$routes->get('/stock', 'Stock::index');
$routes->post('/stock/add', 'Stock::add');
$routes->post('/stock/out', 'Stock::stockOut');


// ===== OPTIONAL: AUTH (if needed) =====
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');