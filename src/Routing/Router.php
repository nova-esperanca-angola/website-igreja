<?php

declare(strict_types=1);

namespace Imne\Website\Routing;

use Imne\Website\Controllers\PageController;

final class Router
{
    /** @var array<string, Route> */
    private array $routesByPath = [];

    /**
     * @param list<Route> $routes
     */
    public function __construct(
        private readonly array $routes,
        private readonly PageController $controller,
    ) {
        foreach ($routes as $route) {
            $this->routesByPath[$route->path] = $route;
        }
    }

    public function dispatch(Request $request): Response
    {
        if ($this->isUnsafePath($request)) {
            return $this->controller->renderNotFound($request->path);
        }

        $exactRoute = $this->routesByPath[$request->path] ?? null;

        if ($exactRoute !== null) {
            if (!in_array($request->method, $exactRoute->methods, true)) {
                return $this->controller->renderMethodNotAllowed($request->path, $exactRoute->methods);
            }

            if ($this->hasRedundantTrailingSlash($request, $exactRoute)) {
                return $this->redirectPermanent($exactRoute->path, $request->query);
            }

            $response = $this->controller->renderRoute($exactRoute);

            if ($request->method === 'HEAD') {
                return new Response(
                    statusCode: $response->statusCode,
                    body: '',
                    headers: $response->headers,
                );
            }

            return $response;
        }

        $canonicalRoute = $this->findCanonicalRouteForRedirect($request->path);
        if ($canonicalRoute !== null) {
            if (!in_array($request->method, $canonicalRoute->methods, true)) {
                return $this->controller->renderMethodNotAllowed($request->path, $canonicalRoute->methods);
            }

            return $this->redirectPermanent($canonicalRoute->path, $request->query);
        }

        return $this->controller->renderNotFound($request->path);
    }

    /**
     * @return list<Route>
     */
    public function getRoutes(): array
    {
        return $this->routes;
    }

    private function isUnsafePath(Request $request): bool
    {
        $decodedRaw = rawurldecode($request->rawPath);

        if (str_contains($request->path, "\0") || str_contains($decodedRaw, "\0")) {
            return true;
        }

        if (preg_match('#(^|/)\.\.(/|$)#', $request->path) === 1) {
            return true;
        }

        return preg_match('#(^|/)\.\.(/|$)#', $decodedRaw) === 1;
    }

    private function hasRedundantTrailingSlash(Request $request, Route $route): bool
    {
        if ($route->path === '/') {
            return false;
        }

        return str_ends_with($request->rawPath, '/');
    }

    private function findCanonicalRouteForRedirect(string $path): ?Route
    {
        $lower = strtolower($path);

        if (str_ends_with($lower, '.php')) {
            $withoutPhp = substr($lower, 0, -4);
            if ($withoutPhp === '/index' || $withoutPhp === '') {
                $withoutPhp = '/';
            }

            return $this->routesByPath[$withoutPhp] ?? null;
        }

        if ($lower !== $path) {
            return $this->routesByPath[$lower] ?? null;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $query
     */
    private function redirectPermanent(string $targetPath, array $query): Response
    {
        $location = $targetPath;
        if ($query !== []) {
            $queryString = http_build_query($query);
            if ($queryString !== '') {
                $location .= '?' . $queryString;
            }
        }

        return new Response(
            statusCode: 301,
            body: '',
            headers: [
                'Location' => $location,
                'Content-Type' => 'text/html; charset=UTF-8',
            ],
        );
    }
}
