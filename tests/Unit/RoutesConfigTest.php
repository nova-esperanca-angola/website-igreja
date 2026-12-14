<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use Imne\Website\Routing\Route;
use PHPUnit\Framework\TestCase;

final class RoutesConfigTest extends TestCase
{
    private string $projectRoot;

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__, 2);
    }

    public function testAppConfigReturnsExpectedInstitutionalMetadata(): void
    {
        $configFile = $this->projectRoot . '/src/Config/app.php';
        self::assertFileExists($configFile);

        $config = require $configFile;
        self::assertIsArray($config);

        self::assertSame('Igreja Missionária Nova Esperança', $config['name'] ?? null);
        self::assertSame('IMNE', $config['short_name'] ?? null);
        self::assertSame('pt-AO', $config['lang'] ?? null);
        self::assertSame('Africa/Luanda', $config['timezone'] ?? null);
        self::assertArrayHasKey('base_path', $config);
        self::assertIsString($config['base_path']);
        self::assertDirectoryExists((string) ($config['views_path'] ?? ''));
        self::assertFileExists((string) ($config['data_file'] ?? ''));
    }

    public function testRoutesConfigContainsExactSevenCanonicalInstitutionalRoutes(): void
    {
        $routesFile = $this->projectRoot . '/src/Config/routes.php';
        self::assertFileExists($routesFile);

        $routes = require $routesFile;
        self::assertIsArray($routes);
        self::assertCount(7, $routes);

        $expectedPaths = [
            '/',
            '/sobre',
            '/cultos',
            '/ministerios',
            '/escola-infantil',
            '/contribuir',
            '/contato',
        ];

        $actualPaths = [];
        $actualNames = [];
        $viewsPath = $this->projectRoot . '/src/Views';

        foreach ($routes as $route) {
            self::assertInstanceOf(Route::class, $route);
            self::assertNotEmpty($route->name);
            self::assertNotEmpty($route->path);
            self::assertStringStartsWith('/', $route->path);
            self::assertStringNotContainsString('.php', $route->path);
            self::assertNotEmpty($route->title);
            self::assertNotEmpty($route->description);
            self::assertContains('GET', $route->methods);
            self::assertContains('HEAD', $route->methods);
            self::assertTrue($route->inNav, "Rota {$route->path} deve constar na navegação principal.");
            self::assertFileExists($viewsPath . '/' . ltrim($route->view, '/'));

            $actualPaths[] = $route->path;
            $actualNames[] = $route->name;
        }

        self::assertSame($expectedPaths, $actualPaths);
        self::assertCount(7, array_unique($actualNames), 'Os nomes das rotas devem ser únicos.');
    }

    public function testEscolaInfantilRouteIsMarkedAsHighlighted(): void
    {
        $routes = require $this->projectRoot . '/src/Config/routes.php';
        $escolaRoute = null;

        foreach ($routes as $route) {
            if ($route instanceof Route && $route->path === '/escola-infantil') {
                $escolaRoute = $route;
                break;
            }
        }

        self::assertInstanceOf(Route::class, $escolaRoute);
        self::assertTrue($escolaRoute->highlight);
    }
}
