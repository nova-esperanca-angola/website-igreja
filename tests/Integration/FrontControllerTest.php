<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Integration;

use Imne\Website\Controllers\PageController;
use Imne\Website\Routing\Request;
use Imne\Website\Routing\Route;
use Imne\Website\Routing\Router;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class FrontControllerTest extends TestCase
{
    private string $projectRoot;
    /** @var array<string, mixed> */
    private array $appConfig;
    /** @var list<Route> */
    private array $routes;
    private PageController $controller;
    private Router $router;

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__, 2);
        $this->appConfig = require $this->projectRoot . '/src/Config/app.php';
        $this->routes = require $this->projectRoot . '/src/Config/routes.php';

        $this->controller = new PageController(
            viewsPath: $this->appConfig['views_path'],
            appConfig: $this->appConfig,
            navRoutes: $this->routes,
        );

        $this->router = new Router($this->routes, $this->controller);
    }

    public function testFrontControllerFileExists(): void
    {
        self::assertFileExists($this->projectRoot . '/public/index.php');
        self::assertDirectoryExists($this->projectRoot . '/public/assets');
    }

    public function testAllPagesRenderSemanticHtmlWithCleanNavigationLinks(): void
    {
        foreach ($this->routes as $route) {
            $response = $this->router->dispatch(
                Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $route->path])
            );

            self::assertSame(200, $response->statusCode);
            self::assertStringContainsString('<!DOCTYPE html>', $response->body);
            self::assertStringContainsString('<html lang="pt-AO"', $response->body);
            self::assertStringContainsString('<title>' . $route->title . ' | IMNE</title>', $response->body);
            self::assertStringContainsString('<nav', $response->body);
            self::assertStringContainsString('<main', $response->body);
            self::assertStringContainsString('<footer', $response->body);
            self::assertStringNotContainsString('.php"', $response->body, 'Links de navegação não devem expor extensão .php.');

            foreach ($this->routes as $navRoute) {
                self::assertStringContainsString('href="' . $navRoute->path . '"', $response->body);
            }
        }
    }

    public function testLayoutLoadsDesignSystemAssetsAndAccessibilityAids(): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'])
        );

        self::assertMatchesRegularExpression('#<link rel="stylesheet" href="/assets/css/app\.css\?v=\d+">#', $response->body);
        self::assertStringContainsString('href="/assets/img/logo-imne.svg"', $response->body);
        self::assertStringContainsString('<meta name="theme-color" content="#C8201D">', $response->body);
        self::assertStringContainsString('href="#conteudo-principal"', $response->body, 'Deve haver link para saltar ao conteúdo.');
        self::assertStringContainsString('aria-controls="menu-principal"', $response->body);
        self::assertStringContainsString('aria-current="page"', $response->body);
        self::assertStringContainsString('https://wa.me/244930561688', $response->body);
        self::assertStringNotContainsString('fonts.googleapis', $response->body);
        self::assertStringNotContainsString('cdn.tailwindcss', $response->body, 'Tailwind deve ser compilado, nunca via CDN.');

        self::assertFileExists($this->projectRoot . '/public/assets/css/app.css');
        self::assertFileExists($this->projectRoot . '/public/assets/img/logo-imne.svg');
    }

    public function testEscolaInfantilPageContainsExternalPortalCta(): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/escola-infantil'])
        );

        self::assertSame(200, $response->statusCode);
        self::assertStringContainsString('https://escola.novaesperanca.ao', $response->body);
    }

    public function testNotFoundPageEscapesMaliciousRequestedPath(): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/<script>alert(1)</script>'])
        );

        self::assertSame(404, $response->statusCode);
        self::assertStringNotContainsString('<script>alert(1)</script>', $response->body);
        self::assertStringContainsString('href="/"', $response->body);
    }

    public function testPageControllerRejectsMissingOrUnsafeViewPath(): void
    {
        $unsafeRoute = new Route(
            name: 'unsafe',
            path: '/unsafe',
            methods: ['GET'],
            title: 'Unsafe',
            description: 'Unsafe view test',
            view: '../../composer.json',
        );

        $this->expectException(RuntimeException::class);
        $this->controller->renderRoute($unsafeRoute);
    }
}
