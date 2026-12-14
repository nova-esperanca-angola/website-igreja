<?php

declare(strict_types=1);

namespace Imne\Website\Controllers;

use Imne\Website\Routing\Response;
use Imne\Website\Routing\Route;
use RuntimeException;

final class PageController
{
    /** @var array<string, mixed>|null Dados institucionais (docs/dados-institucionais.json), lidos uma vez. */
    private ?array $institutionalData = null;

    /**
     * @param array<string, mixed> $appConfig
     * @param list<Route>          $navRoutes
     */
    public function __construct(
        private readonly string $viewsPath,
        private readonly array $appConfig,
        private readonly array $navRoutes = [],
    ) {}

    public function renderRoute(Route $route): Response
    {
        $html = $this->renderWithLayout(
            viewRelativePath: $route->view,
            pageTitle: $route->title,
            pageDescription: $route->description,
            currentPath: $route->path,
            viewData: ['route' => $route],
        );

        return new Response(
            statusCode: 200,
            body: $html,
            headers: ['Content-Type' => 'text/html; charset=UTF-8'],
        );
    }

    public function renderNotFound(string $requestedPath): Response
    {
        $html = $this->renderWithLayout(
            viewRelativePath: 'errors/404.php',
            pageTitle: 'Página Não Encontrada (404)',
            pageDescription: 'A página solicitada não foi encontrada no portal da IMNE.',
            currentPath: '',
            viewData: ['requestedPath' => $requestedPath],
        );

        return new Response(
            statusCode: 404,
            body: $html,
            headers: ['Content-Type' => 'text/html; charset=UTF-8'],
        );
    }

    /**
     * @param list<string> $allowedMethods
     */
    public function renderMethodNotAllowed(string $requestedPath, array $allowedMethods): Response
    {
        $allowHeader = implode(', ', $allowedMethods);

        $html = $this->renderWithLayout(
            viewRelativePath: 'errors/405.php',
            pageTitle: 'Método Não Permitido (405)',
            pageDescription: 'O método HTTP utilizado não é permitido para este endereço.',
            currentPath: '',
            viewData: [
                'requestedPath' => $requestedPath,
                'allowedMethods' => $allowedMethods,
            ],
        );

        return new Response(
            statusCode: 405,
            body: $html,
            headers: [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Allow' => $allowHeader,
            ],
        );
    }

    /**
     * @param array<string, mixed> $viewData
     */
    private function renderWithLayout(
        string $viewRelativePath,
        string $pageTitle,
        string $pageDescription,
        string $currentPath,
        array $viewData = [],
    ): string {
        $viewFile = $this->resolveSafeViewPath($viewRelativePath);
        $layoutFile = $this->resolveSafeViewPath('layouts/base.php');

        $content = $this->renderTemplate($viewFile, array_merge($viewData, [
            'app' => $this->appConfig,
            'dados' => $this->institutionalData(),
            'pageTitle' => $pageTitle,
            'pageDescription' => $pageDescription,
            'currentPath' => $currentPath,
        ]));

        return $this->renderTemplate($layoutFile, [
            'app' => $this->appConfig,
            'navRoutes' => $this->navRoutes,
            'dados' => $this->institutionalData(),
            'pageTitle' => $pageTitle,
            'pageDescription' => $pageDescription,
            'currentPath' => $currentPath,
            'content' => $content,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function institutionalData(): array
    {
        if ($this->institutionalData !== null) {
            return $this->institutionalData;
        }

        $dataFile = (string) ($this->appConfig['data_file'] ?? '');
        if ($dataFile === '' || !is_file($dataFile)) {
            return $this->institutionalData = [];
        }

        $decoded = json_decode((string) file_get_contents($dataFile), true, 512, JSON_THROW_ON_ERROR);

        return $this->institutionalData = is_array($decoded) ? $decoded : [];
    }

    private function resolveSafeViewPath(string $relativePath): string
    {
        $realBase = realpath($this->viewsPath);
        if ($realBase === false || !is_dir($realBase)) {
            throw new RuntimeException('Diretório de views inválido: ' . $this->viewsPath);
        }

        $candidate = $realBase . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);
        $realTarget = realpath($candidate);

        if ($realTarget === false || !is_file($realTarget)) {
            throw new RuntimeException('Arquivo de view não encontrado: ' . $relativePath);
        }

        $normalizedBase = rtrim($realBase, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (!str_starts_with($realTarget, $normalizedBase)) {
            throw new RuntimeException('Caminho de view fora do diretório permitido: ' . $relativePath);
        }

        return $realTarget;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function renderTemplate(string $templateFile, array $data): string
    {
        $e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $partial = fn (string $name, array $vars = []): string => $this->renderTemplate(
            $this->resolveSafeViewPath('partials/' . $name . '.php'),
            $vars,
        );

        extract($data, EXTR_SKIP);

        ob_start();
        require $templateFile;
        $output = ob_get_clean();

        if (!is_string($output)) {
            throw new RuntimeException('Falha ao capturar saída do template: ' . $templateFile);
        }

        return $output;
    }
}
