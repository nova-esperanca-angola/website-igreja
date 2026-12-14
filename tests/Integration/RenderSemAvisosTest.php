<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Integration;

use ErrorException;
use Imne\Website\Controllers\PageController;
use Imne\Website\Routing\Request;
use Imne\Website\Routing\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Critério de aceitação da Fase 5: renderização 100% no servidor (PHP 8.2+)
 * sem avisos, notices nem deprecações, com HTML estruturalmente válido.
 */
final class RenderSemAvisosTest extends TestCase
{
    private Router $router;
    private int $nivelAnterior;

    protected function setUp(): void
    {
        $this->nivelAnterior = error_reporting(E_ALL);
        set_error_handler(static function (int $nivel, string $mensagem, string $ficheiro, int $linha): never {
            throw new ErrorException($mensagem, 0, $nivel, $ficheiro, $linha);
        });

        $root = dirname(__DIR__, 2);
        $app = require $root . '/src/Config/app.php';
        $routes = require $root . '/src/Config/routes.php';
        $this->router = new Router($routes, new PageController($app['views_path'], $app, $routes));
    }

    protected function tearDown(): void
    {
        restore_error_handler();
        error_reporting($this->nivelAnterior);
    }

    /**
     * @return array<string, array{string, string, int}>
     */
    public static function pedidos(): array
    {
        return [
            'inicio' => ['GET', '/', 200],
            'sobre' => ['GET', '/sobre', 200],
            'cultos' => ['GET', '/cultos', 200],
            'ministerios' => ['GET', '/ministerios', 200],
            'escola' => ['GET', '/escola-infantil', 200],
            'contribuir' => ['GET', '/contribuir', 200],
            'contato' => ['GET', '/contato', 200],
            'erro-404' => ['GET', '/nao-existe', 404],
            'erro-405' => ['POST', '/contato', 405],
        ];
    }

    #[DataProvider('pedidos')]
    public function testRendersWithoutNoticesAndWithValidStructure(string $metodo, string $caminho, int $estado): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => $metodo, 'REQUEST_URI' => $caminho])
        );

        self::assertSame($estado, $response->statusCode);
        $html = $response->body;

        self::assertSame(1, preg_match_all('/<h1[\s>]/', $html), 'Cada página tem exactamente um <h1>.');
        self::assertSame(1, substr_count($html, '<header'));
        self::assertSame(1, substr_count($html, '<footer'));
        self::assertSame(1, substr_count($html, 'id="menu-principal"'));

        preg_match_all('/\sid="([^"]+)"/', $html, $ids);
        self::assertSame(
            [],
            array_keys(array_filter(array_count_values($ids[1]), static fn (int $n): bool => $n > 1)),
            'IDs duplicados no HTML.',
        );

        preg_match_all('/aria-labelledby="([^"]+)"/', $html, $referencias);
        foreach ($referencias[1] as $referencia) {
            self::assertContains($referencia, $ids[1], "aria-labelledby aponta para id inexistente: {$referencia}");
        }

        self::assertStringStartsWith('<!DOCTYPE html>', $html);
        self::assertMatchesRegularExpression('/<\/html>\r?\n\z/', $html);
    }
}
