<?php
/**
 * BookStore - Front Controller (Router)
 */
session_start();

// Base path
define('BASE_PATH', __DIR__ . '/');
define('BASE_URL', '/bookstore/');

// Autoload
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'helpers/functions.php';

// Parse request
$controller = isset($_GET['controller']) ? sanitize($_GET['controller']) : 'book';
$action = isset($_GET['action']) ? sanitize($_GET['action']) : 'home';

// Controller mapping
$controllerMap = [
    'user'      => 'UserController',
    'book'      => 'BookController',
    'order'     => 'OrderController',
    'review'    => 'ReviewController',
    'chatbot'   => 'ChatbotController',
    'category'  => 'CategoryController',
    'promotion' => 'PromotionController',
    'admin'     => 'AdminController',
];

// Resolve controller
$controllerName = isset($controllerMap[$controller]) ? $controllerMap[$controller] : 'BookController';
$controllerFile = BASE_PATH . 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $ctrl = new $controllerName();
    $actionMethod = $action . 'Action';

    if (method_exists($ctrl, $actionMethod)) {
        $ctrl->$actionMethod();
    } else {
        http_response_code(404);
        include BASE_PATH . 'views/errors/404.php';
    }
} else {
    http_response_code(404);
    echo '<h1>404 - Trang không tồn tại</h1>';
}
