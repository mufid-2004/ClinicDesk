<?php
/*
 * ClinicDesk - Clinic Management System
      Mufid Shehada  120220424
 */

// start the session at the beginning of every request
session_start();

// load config and core files
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';
require_once __DIR__ . '/core/Validator.php';

// get the page and action from the URL
// if nothing is set, go to auth page by default
$page   = $_GET['page']   ?? 'auth';
$action = $_GET['action'] ?? 'index';

// clean the inputs - only allow letters and underscores
// this prevents any path traversal attacks
$page   = preg_replace('/[^a-z_]/', '', strtolower($page));
$action = preg_replace('/[^a-z_]/', '', strtolower($action));

// if we are on the auth page and no action is set, show login
if ($page === 'auth' && !isset($_GET['action'])) {
    $action = 'login';
}

// map page names to controller class names
$controllerMap = array(
    'auth'          => 'AuthController',
    'dashboard'     => 'DashboardController',
    'users'         => 'UserController',
    'doctors'       => 'DoctorController',
    'appointments'  => 'AppointmentController',
    'prescriptions' => 'PrescriptionController',
    'reports'       => 'ReportController',
    'api' => 'ApiController',
);

// check if the page exists in our map
if (!isset($controllerMap[$page])) {
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

// build the path to the controller file
$controllerFile = __DIR__ . '/controllers/' . $controllerMap[$page] . '.php';

// check if the controller file exists on disk
if (!file_exists($controllerFile)) {
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

// load the controller file
require_once $controllerFile;

// create an instance of the controller class
$controllerClass = $controllerMap[$page];
$controller = new $controllerClass();

// if the request is POST, look for a _post version of the method
// for example: book becomes book_post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $action . '_post';
    if (method_exists($controller, $postAction)) {
        $action = $postAction;
    }
}

// check the action method exists in the controller
if (!method_exists($controller, $action)) {
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

// finally call the method
$controller->$action();