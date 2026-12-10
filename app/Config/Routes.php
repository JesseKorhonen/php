<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get("students/findbystudentcode/(:segment)","Students::findByStudentcode/$1");
$routes->post("students/addgrade/(:segment)","Students::addgrade");
$routes->resource('students');