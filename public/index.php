<?php

require_once __DIR__ . '/../vendor/autoload.php';

/** rotas */
$routes =  require_once __DIR__ . '/../config/routes.php';

/** @var \Psr\Container\ContainerInterface $diContainer */
$diContainer = require_once __DIR__ . '/../config/dependencies.php';

// metodo: front controller
$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$httpMethod = $_SERVER['REQUEST_METHOD'];

$key = "$httpMethod|$pathInfo";

$controllerClass = $routes[$key] ?? \Mvc\Controller\Error404Controller::class;

$controller = $diContainer->get($controllerClass);


$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();

$creator = new \Nyholm\Psr7Server\ServerRequestCreator(
    $psr17Factory,
    $psr17Factory,
    $psr17Factory,
    $psr17Factory
);

$request  = $creator->fromGlobals();

/** @var \Psr\Http\Server\RequestHandlerInterface $controller */
try {
    $response = $controller->handle($request);
} catch (\RuntimeException | \JsonException $e) {
    error_log($e->getMessage());
    $templates = $diContainer->get(\League\Plates\Engine::class);
    $response = new \Nyholm\Psr7\Response(503, [], $templates->render('error404', [
        'retryUrl' => $_SERVER['REQUEST_URI'],
    ]));
}

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header(sprintf('%s: %s', $name, $value), false);
    }
}

echo $response->getBody();
