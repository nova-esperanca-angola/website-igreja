<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use Imne\Website\Routing\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    #[DataProvider('providePathsToNormalize')]
    public function testNormalizePath(string $uri, string $basePath, string $expected): void
    {
        self::assertSame($expected, Request::normalizePath($uri, $basePath));
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function providePathsToNormalize(): array
    {
        return [
            'raiz simples' => ['/', '', '/'],
            'string vazia vira raiz' => ['', '', '/'],
            'multiplas barras na raiz' => ['///', '', '/'],
            'remove barra final' => ['/sobre/', '', '/sobre'],
            'colapsa barras duplicadas' => ['//cultos///', '', '/cultos'],
            'remove query string e fragmento' => ['/cultos?dia=domingo#manha', '', '/cultos'],
            'decodifica percent-encoding' => ['/%73obre', '', '/sobre'],
            'subdiretorio com rota' => ['/igreja/sobre', '/igreja', '/sobre'],
            'subdiretorio com barra final na config' => ['/igreja/cultos/', '/igreja/', '/cultos'],
            'subdiretorio na raiz sem barra' => ['/igreja', '/igreja', '/'],
            'subdiretorio na raiz com barra' => ['/igreja/', '/igreja', '/'],
            'nao remove prefixo parcial de outro segmento' => ['/igreja-sede/sobre', '/igreja', '/igreja-sede/sobre'],
        ];
    }

    public function testFromGlobalsBuildsNormalizedImmutableRequest(): void
    {
        $request = Request::fromGlobals(
            [
                'REQUEST_METHOD' => 'get',
                'REQUEST_URI' => '/contato/?utm_source=whatsapp',
            ],
            [
                'utm_source' => 'whatsapp',
            ]
        );

        self::assertSame('GET', $request->method);
        self::assertSame('/contato/', $request->rawPath);
        self::assertSame('/contato', $request->path);
        self::assertSame(['utm_source' => 'whatsapp'], $request->query);
    }

    public function testFromGlobalsDefaultsToGetAndRoot(): void
    {
        $request = Request::fromGlobals([]);

        self::assertSame('GET', $request->method);
        self::assertSame('/', $request->rawPath);
        self::assertSame('/', $request->path);
        self::assertSame([], $request->query);
    }
}
