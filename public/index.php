<?php
declare(strict_types=1);

use App\Bootstrap\Container;
use App\Http\{OrderController, Router};

require __DIR__ . '/../autoload.php';

$container = new Container(__DIR__ . '/../storage');
$controller = new OrderController(
    fn(string $type) => $container->orderService($type),
    $container->orderReader(),
);

$router = new Router();
$router->add('POST', '/orders', fn(array $p) => $controller->create($_GET, (string) file_get_contents('php://input')));
$router->add('GET', '/orders/{id}', fn(array $p) => $controller->show((int) $p['id']));

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Page front : sert simplement le fichier HTML, le domaine n'est pas concerné
if ($method === 'GET' && $path === '/') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/app.html');
    exit;
}

$router->dispatch($method, $path);
