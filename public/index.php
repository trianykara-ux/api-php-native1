<?php
define('ROOT_PATH', __DIR__ . '/..'); 

use Src\Router;
use Src\Controllers\UserController;

require_once ROOT_PATH . '/src/Router.php';
require_once ROOT_PATH . '/src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

$router->add('GET', '/PJ/api-php-native1/public/api/v1/users', [$userController, 'index']);

$router->add('GET', '/PJ/api-php-native1/public/api/v1/users/1', function() use ($userController) {

    $userController->show(1);
});

$router->run();