<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use Imne\Website\Controllers\PageController;
use Imne\Website\Routing\Request;
use Imne\Website\Routing\Route;
use Imne\Website\Routing\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $projectRoot = dirname(__DIR__, 2);
        $appConfig = require $projectRoot . '/src/Config/app.php';
        $routes = require $projectRoot . '/src/Config/routes.php';

        $controller = new PageController(
            viewsPath: $appConfig['views_path'],
            appConfig: $appConfig,
            navRoutes: $routes,
        );

        $this->router = new Router($routes, $controller);
    }

    #[DataProvider('provideInstitutionalRoutes')]
    public function testDispatchesAllInstitutionalRoutesWithHttp200(string $path, string $expectedTitle): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path])
        );

        self::assertSame(200, $response->statusCode);
        self::assertSame('text/html; charset=UTF-8', $response->headers['Content-Type'] ?? null);
        self::assertStringContainsString($expectedTitle, $response->body);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function provideInstitutionalRoutes(): array
    {
        return [
            'home' => ['/', 'Início'],
            'sobre' => ['/sobre', 'Sobre a Igreja'],
            'cultos' => ['/cultos', 'Cultos e Horários'],
            'ministerios' => ['/ministerios', 'Ministérios'],
            'escola-infantil' => ['/escola-infantil', 'Escola Infantil Nova Esperança'],
            'contribuir' => ['/contribuir', 'Contribuir'],
            'contato' => ['/contato', 'Contacto e Localização'],
        ];
    }

    public function testHeadRequestReturns200WithEmptyBody(): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'HEAD', 'REQUEST_URI' => '/cultos'])
        );

        self::assertSame(200, $response->statusCode);
        self::assertSame('text/html; charset=UTF-8', $response->headers['Content-Type'] ?? null);
        self::assertSame('', $response->body);
    }

    public function testPreservesQueryStringOnValidRoute(): void
    {
        $request = Request::fromGlobals(
            ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/cultos?dia=domingo'],
            ['dia' => 'domingo']
        );

        $response = $this->router->dispatch($request);

        self::assertSame(200, $response->statusCode);
        self::assertSame('domingo', $request->query['dia']);
    }

    #[DataProvider('provideCanonicalRedirects')]
    public function testRedirectsNonCanonicalUrlsWith301(
        string $requestUri,
        array $query,
        string $expectedLocation
    ): void {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $requestUri], $query)
        );

        self::assertSame(301, $response->statusCode);
        self::assertSame($expectedLocation, $response->headers['Location'] ?? null);
    }

    /**
     * @return array<string, array{0: string, 1: array<string, string>, 2: string}>
     */
    public static function provideCanonicalRedirects(): array
    {
        return [
            'extensao php em rota valida' => ['/sobre.php', [], '/sobre'],
            'index.php para raiz' => ['/index.php', [], '/'],
            'extensao php preservando query string' => ['/cultos.php?origem=wa', ['origem' => 'wa'], '/cultos?origem=wa'],
            'maiuscula inicial' => ['/Sobre', [], '/sobre'],
            'tudo maiusculo' => ['/MINISTERIOS', [], '/ministerios'],
            'maiuscula preservando query string' => ['/Contato?ref=ig', ['ref' => 'ig'], '/contato?ref=ig'],
            'barra final em rota valida' => ['/sobre/', [], '/sobre'],
            'barra final preservando query string' => ['/cultos/?dia=domingo', ['dia' => 'domingo'], '/cultos?dia=domingo'],
        ];
    }

    #[DataProvider('provideDisallowedMethodRequests')]
    public function testReturns405WithAllowHeaderForUnsupportedMethods(string $method, string $path): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => $method, 'REQUEST_URI' => $path])
        );

        self::assertSame(405, $response->statusCode);
        self::assertSame('GET, HEAD', $response->headers['Allow'] ?? null);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function provideDisallowedMethodRequests(): array
    {
        return [
            'POST em /sobre' => ['POST', '/sobre'],
            'DELETE em /cultos' => ['DELETE', '/cultos'],
            'POST em /contato na fase 2' => ['POST', '/contato'],
            'PUT em /' => ['PUT', '/'],
        ];
    }

    #[DataProvider('provideNotFoundPaths')]
    public function testReturns404ForUnknownOrUnsafePaths(string $path): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path])
        );

        self::assertSame(404, $response->statusCode);
        self::assertStringContainsString('404', $response->body);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function provideNotFoundPaths(): array
    {
        return [
            'pagina inexistente' => ['/pagina-que-nao-existe'],
            'subrota invalida' => ['/sobre/subrota-invalida'],
            'arquivo php inexistente' => ['/inexistente.php'],
            'path traversal direto' => ['/../src/Config/app.php'],
            'path traversal encoded' => ['/%2e%2e/composer.json'],
            'null byte encoded' => ['/sobre%00'],
        ];
    }

    public function testGetRoutesReturnsConfiguredRoutes(): void
    {
        $routes = $this->router->getRoutes();

        self::assertCount(7, $routes);
        self::assertContainsOnlyInstancesOf(Route::class, $routes);
    }
}
