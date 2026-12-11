<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get("students/findbystudentcode/(:segment)","Students::findByStudentcode/$1");
$routes->post("students/addgrade","Students::addgrade");
$routes->put("students/updategrade/(:segment)","Students::updategrade/$1");
$routes->get("students/findbelowlimit/(:segment)","Students::findbelowlimit/$1");
$routes->resource('students');