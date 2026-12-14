<?php

declare(strict_types=1);

use Imne\Website\Controllers\PageController;
use Imne\Website\Routing\Request;
use Imne\Website\Routing\Response;
use Imne\Website\Routing\Router;

// Suporte a arquivos estáticos reais no servidor embutido do PHP (php -S)
if (PHP_SAPI === 'cli-server') {
    $uriPath = explode('?', (string) ($_SERVER['REQUEST_URI'] ?? '/'), 2)[0];
    $decodedPath = rawurldecode($uriPath);

    if ($decodedPath !== '/' && !str_contains($decodedPath, '/.') && !str_ends_with(strtolower($decodedPath), '.php')) {
        $publicRoot = realpath(__DIR__);
        $candidate = $publicRoot !== false ? realpath($publicRoot . $decodedPath) : false;

        if (
            $publicRoot !== false
            && $candidate !== false
            && is_file($candidate)
            && str_starts_with($candidate, $publicRoot . DIRECTORY_SEPARATOR)
        ) {
            return false;
        }
    }
}

$projectRoot = dirname(__DIR__);
require_once $projectRoot . '/vendor/autoload.php';

/** @var array<string, mixed> $appConfig */
$appConfig = require $projectRoot . '/src/Config/app.php';
/** @var list<\Imne\Website\Routing\Route> $routes */
$routes = require $projectRoot . '/src/Config/routes.php';

date_default_timezone_set((string) ($appConfig['timezone'] ?? 'Africa/Luanda'));

try {
    $controller = new PageController(
        viewsPath: (string) $appConfig['views_path'],
        appConfig: $appConfig,
        navRoutes: $routes,
    );

    $router = new Router($routes, $controller);
    $request = Request::fromGlobals(
        server: $_SERVER,
        query: $_GET,
        basePath: (string) ($appConfig['base_path'] ?? ''),
    );

    $response = $router->dispatch($request);
    $response->send();
} catch (Throwable $exception) {
    error_log('[IMNE] Erro interno no Front Controller: ' . $exception->getMessage());

    $errorResponse = new Response(
        statusCode: 500,
        body: '<!DOCTYPE html><html lang="pt-AO"><head><meta charset="UTF-8"><title>Erro Interno | IMNE</title></head><body><h1>Erro interno do servidor (500)</h1><p>Não foi possível processar a sua solicitação no momento.</p></body></html>',
        headers: ['Content-Type' => 'text/html; charset=UTF-8'],
    );
    $errorResponse->send();
}
