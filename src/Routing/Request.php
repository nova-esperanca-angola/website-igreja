<?php

declare(strict_types=1);

namespace Imne\Website\Routing;

final readonly class Request
{
    /**
     * @param array<string, mixed> $query
     */
    public function __construct(
        public string $method,
        public string $rawPath,
        public string $path,
        public array $query = [],
    ) {}

    /**
     * @param array<string, mixed> $server
     * @param array<string, mixed> $query
     */
    public static function fromGlobals(array $server, array $query = [], string $basePath = ''): self
    {
        $method = strtoupper(trim((string) ($server['REQUEST_METHOD'] ?? 'GET')));
        if ($method === '') {
            $method = 'GET';
        }

        $requestUri = (string) ($server['REQUEST_URI'] ?? '/');
        $rawPath = self::extractRawPath($requestUri);
        $normalizedPath = self::normalizePath($requestUri, $basePath);

        return new self(
            method: $method,
            rawPath: $rawPath,
            path: $normalizedPath,
            query: $query,
        );
    }

    public static function normalizePath(string $uri, string $basePath = ''): string
    {
        $path = self::extractRawPath($uri);
        $path = rawurldecode($path);

        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }

        $collapsed = preg_replace('#/+#', '/', $path);
        $path = is_string($collapsed) ? $collapsed : '/';

        $normalizedBase = trim($basePath);
        if ($normalizedBase !== '' && $normalizedBase !== '/') {
            $normalizedBase = '/' . trim($normalizedBase, '/');
            if ($path === $normalizedBase || $path === $normalizedBase . '/') {
                return '/';
            }
            if (str_starts_with($path, $normalizedBase . '/')) {
                $path = substr($path, strlen($normalizedBase));
            }
        }

        if ($path !== '/') {
            $path = rtrim($path, '/');
            if ($path === '') {
                $path = '/';
            }
        }

        return $path;
    }

    private static function extractRawPath(string $uri): string
    {
        $withoutFragment = explode('#', $uri, 2)[0];
        $withoutQuery = explode('?', $withoutFragment, 2)[0];

        return $withoutQuery === '' ? '/' : $withoutQuery;
    }
}
