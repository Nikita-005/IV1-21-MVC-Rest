<?php

use Src\Services\Request;

spl_autoload_register(function (string $className) {
    require_once __DIR__ .'/../' .str_replace('\\', '/', $className). '.php';
});

$request = new Request();

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $route = $_GET['route'] ?? '';
    $routes = require __DIR__ .'/../src/config/routes_api.php';
    $isRouteFound = false;
foreach ($routes as $pattern => $controllerAndAction) {
    preg_match($pattern, $route, $matches);
    if (!empty($matches)) {
        $isRouteFound = true;
        break;
    }
}


if (!$isRouteFound) {
    throw new \Src\Exceptions\NotFoundException();
}

$controllerName = $controllerAndAction[0];

unset($matches[0]);
if(!isset($controllerAndAction[$method])){
    throw new \Src\Exceptions\InvalidMethodException('Method not support');
}
$actionName = $controllerAndAction[$method];
$controller = new $controllerName();
$controller->$actionName(...$matches);
} catch (\Src\Exceptions\DbException $e) {
    $view = new \Src\Views\View('default');
    $view->displayJson(['error' => $e->getMessage()], 500);
} catch (\Src\Exceptions\NotFoundException $e){
    $view = new \Src\Views\View('default');
    $view->displayJson(['error' => $e->getMessage()], 404);
} catch (\Src\Exceptions\UnauthorizedException $e) {
    header('WWW-Authenticate: Bearer');
    $view = new \Src\Views\View('default');
    $view->displayJson(['error' => $e->getMessage()], 401);
}