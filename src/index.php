<?php

require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/Router.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Controllers/Controller.php';

// Autoloading
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = '';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Load routes
$router = new Core\Router();

$router->get('/', 'HomeController@index');
$router->get('/CH4-SFW', 'PageController@ch4sfw');
$router->get('/CH5-SFWG', 'PageController@ch5sfwg');
$router->get('/CH6-SFWGJ', 'PageController@ch6sfwgj');
$router->get('/CH6-SFWGJ-THREE-TABLE-1', 'PageController@ch6sfwgj3t1');
$router->get('/CH6-SFWGJ-THREE-TABLE-2', 'PageController@ch6sfwgj3t2');
$router->get('/CH6-SFWGJ-FOUR-TABLE-1', 'PageController@ch6sfwgj4t1');
$router->get('/CH6-SFWGJ-FOUR-TABLE-2', 'PageController@ch6sfwgj4t2');

// Dispatch
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
