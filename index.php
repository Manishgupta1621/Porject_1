<?php
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

switch (ENVIRONMENT) {
    case 'development':
        // Show all errors except deprecated and notices
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
        ini_set('display_errors', 1);
        // error_reporting(0);
        // ini_set('display_errors', 0);
        break;

    case 'testing':
    case 'production':
        // Suppress all errors
        error_reporting(0);
        ini_set('display_errors', 0);
        break;

    default:
        exit('The application environment is not set correctly.');
}
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$system_path = 'system';
$application_folder = 'application';
$view_folder = '';

if (defined('STDIN')) {
    chdir(dirname(__FILE__));
}

if (($_temp = realpath($system_path)) !== false) {
    $system_path = $_temp . DIRECTORY_SEPARATOR;
} else {
    $system_path = rtrim($system_path, '/\\') . DIRECTORY_SEPARATOR;
}

if (!is_dir($system_path)) {
    exit("Your system folder path does not appear to be set correctly. Please open the following file and correct this: " . pathinfo(__FILE__, PATHINFO_BASENAME));
}

define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('EXT', '.php');
define('BASEPATH', str_replace("\\", "/", $system_path));
define('FCPATH', str_replace(SELF, '', __FILE__));
define('SYSDIR', trim(strrchr(trim(str_replace("\\", "/", $system_path), '/'), '/'), '/'));

if (is_dir($application_folder)) {
    define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);
} else {
    if (!is_dir(BASEPATH . $application_folder . DIRECTORY_SEPARATOR)) {
        exit("Your application folder path does not appear to be set correctly. Please open the following file and correct this: " . SELF);
    }

    define('APPPATH', BASEPATH . $application_folder . DIRECTORY_SEPARATOR);
}

if (!is_dir($view_folder)) {
    if (!empty($view_folder) && is_dir(APPPATH . $view_folder . DIRECTORY_SEPARATOR)) {
        $view_folder = APPPATH . $view_folder;
    } elseif (!is_dir(APPPATH . 'views' . DIRECTORY_SEPARATOR)) {
        exit("Your view folder path does not appear to be set correctly. Please open the following file and correct this: " . SELF);
    } else {
        $view_folder = APPPATH . 'views';
    }
}

define('VIEWPATH', $view_folder . DIRECTORY_SEPARATOR);

// Suppress warnings from specific third-party libraries
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (strpos($errfile, 'vendor/zendframework') !== false) {
        return true; // Suppress errors from Zend Framework
    }
    return false; // Handle all other errors normally
});

// Load the main CodeIgniter framework
require_once BASEPATH . 'core/CodeIgniter.php';

// Restore the default error handler
restore_error_handler();

