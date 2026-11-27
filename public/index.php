<?php
require __DIR__ . '/../app/core.php';
require BASE . '/app/models.php';
require BASE . '/app/controllers.php';

// route => [HTTP method, handler, allowed roles ([] = public)]
$routes = [
    'home'          => ['GET',  'c_home', []],
    'services'      => ['GET',  'c_services', []],
    'api_services'  => ['GET',  'c_api_services', []],
    'api_availability' => ['GET', 'c_api_availability', []],
    'book'          => ['GET',  'c_book', ['client']],
    'book_save'     => ['POST', 'c_book_save', ['client']],
    'my_appointments' => ['GET', 'c_my_appointments', ['client']],
    'login'         => ['GET',  'c_login', []],
    'login_do'      => ['POST', 'c_login_do', []],
    'forgot_password' => ['GET', 'c_forgot_password', []],
    'forgot_password_send' => ['POST', 'c_forgot_password_send', []],
    'reset_password' => ['GET', 'c_reset_password', []],
    'reset_password_save' => ['POST', 'c_reset_password_save', []],
    'register'      => ['GET',  'c_register', []],
    'register_do'   => ['POST', 'c_register_do', []],
    'logout'        => ['POST', 'c_logout', []],
    'service_form'  => ['GET',  'c_service_form', ['admin']],
    'service_save'  => ['POST', 'c_service_save', ['admin']],
    'service_delete'=> ['POST', 'c_service_delete', ['admin']],
    'staff'         => ['GET',  'c_staff', ['admin', 'staff']],
    'staff_form'    => ['GET',  'c_staff_form', ['admin']],
    'staff_save'    => ['POST', 'c_staff_save', ['admin']],
    'staff_delete'  => ['POST', 'c_staff_delete', ['admin']],
    'appointments'  => ['GET',  'c_appointments', ['admin', 'staff']],
    'appt_edit'     => ['GET',  'c_appt_edit', ['admin', 'staff']],
    'appt_update'   => ['POST', 'c_appt_update', ['admin', 'staff']],
    'appt_status'   => ['POST', 'c_appt_status', ['admin', 'staff']],
    'appt_delete'   => ['POST', 'c_appt_delete', ['admin', 'staff']],
    'users'         => ['GET',  'c_users', ['admin']],
];
$r = $_GET['r'] ?? 'home';
if (!isset($routes[$r])) { http_response_code(404); exit('Page not found.'); }
[$method, $handler, $roles] = $routes[$r];
if ($_SERVER['REQUEST_METHOD'] !== $method) { http_response_code(405); exit('Method not allowed.'); }
if ($roles) require_role($roles);
if ($method === 'POST') csrf_check();
try { $handler(); }
catch (PDOException $ex) { error_log($ex->getMessage()); http_response_code(500); exit('Database error. Check app/config.php and that schema.sql was imported.'); }
