<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Authentication::login');  // alapértelmezett = login
$routes->get('auth/login', 'Authentication::login');
$routes->post('auth/login', 'Authentication::attempt');
$routes->post('auth/logout', 'Authentication::logout');
$routes->get('auth/logout', 'Authentication::logout');




$routes->get('tasks', 'Tasks::index');
$routes->get('tasks/new', 'Tasks::new');
$routes->post('tasks/create', 'Tasks::create');
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->post('tasks/update/(:num)', 'Tasks::update/$1');
$routes->post('tasks/delete/(:num)', 'Tasks::delete/$1');
$routes->post('tasks/toggle-status/(:num)', 'Tasks::toggleStatus/$1');



/*
$routes->get('tasks', 'Tasks::index');
$routes->get('/', 'Tasks::index');

$routes->get('tasks/new', 'Tasks::new');
$routes->post('tasks/create', 'Tasks::create');


$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->post('tasks/update/(:num)', 'Tasks::update/$1');

$routes->post('tasks/delete/(:num)', 'Tasks::delete/$1');

$routes->post('tasks/toggle-status/(:num)', 'Tasks::toggleStatus/$1');

$routes->get('auth/login', 'Authentication::login');
$routes->post('auth/login', 'Authentication::attempt');
$routes->get('auth/logout', 'Authentication::logout');
*/

// (:num) → szam, a feladat ID-je
// $1 → a route parameter atadasa a controllernek
