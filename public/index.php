<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

define('BASE_URL', $base);



spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../app/'
        . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/../app/helpers.php';



$url = explode('/', trim(($_GET['url'] ?? '') ?: 'user/home', '/'));



$controller = 'App\\Controllers\\' . ucfirst($url[0]) . 'Controller';


$method = isset($url[1])
    ? lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $url[1]))))
    : 'index';

$params = array_slice($url, 2);


if (!class_exists($controller) || !method_exists($controller, $method)) {
    http_response_code(404);
    exit(
        'Controller: ' . $controller .
        ' | Método: ' . $method
    );
}
(new $controller())->$method(...$params);