<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Integration;

use Imne\Website\Controllers\PageController;
use Imne\Website\Routing\Request;
use Imne\Website\Routing\Route;
use Imne\Website\Routing\Router;
use PHPUnit\Framework\TestCase;

final class SeoProductionTest extends TestCase
{
    private string $projectRoot;
    /** @var array<string, mixed> */
    private array $appConfig;
    private Router $router;

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__, 2);
        $this->appConfig = require $this->projectRoot . '/src/Config/app.php';
        /** @var list<Route> $routes */
        $routes = require $this->projectRoot . '/src/Config/routes.php';

        $controller = new PageController(
            viewsPath: (string) $this->appConfig['views_path'],
            appConfig: $this->appConfig,
            navRoutes: $routes,
        );

        $this->router = new Router($routes, $controller);
    }

    public function testAppConfigDefinesCanonicalSiteUrlAndOgImage(): void
    {
        self::assertSame('https://imne.ao', $this->appConfig['site_url']);
        self::assertSame('/assets/img/og-default.jpg', $this->appConfig['og_image']);
        self::assertFileExists($this->projectRoot . '/public/assets/img/og-default.jpg');
        self::assertLessThanOrEqual(300 * 1024, filesize($this->projectRoot . '/public/assets/img/og-default.jpg'));
    }

    public function testRobotsAndSitemapExistWithCanonicalUrls(): void
    {
        $robotsPath = $this->projectRoot . '/public/robots.txt';
        $sitemapPath = $this->projectRoot . '/public/sitemap.xml';

        self::assertFileExists($robotsPath);
        self::assertFileExists($sitemapPath);

        $robots = (string) file_get_contents($robotsPath);
        $sitemap = (string) file_get_contents($sitemapPath);

        self::assertStringContainsString('Sitemap: https://imne.ao/sitemap.xml', $robots);
        self::assertStringContainsString('User-agent: *', $robots);
        self::assertStringContainsString('<loc>https://imne.ao/</loc>', $sitemap);
        self::assertStringContainsString('<loc>https://imne.ao/cultos</loc>', $sitemap);
        self::assertStringContainsString('<loc>https://imne.ao/escola-infantil</loc>', $sitemap);
        self::assertStringContainsString('<loc>https://imne.ao/contato</loc>', $sitemap);
    }

    public function testPagesEmitOpenGraphAndCanonicalAbsoluteUrls(): void
    {
        $home = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'])
        )->body;

        self::assertStringContainsString('property="og:title"', $home);
        self::assertStringContainsString('property="og:description"', $home);
        self::assertStringContainsString('property="og:image" content="https://imne.ao/assets/img/og-default.jpg"', $home);
        self::assertStringContainsString('property="og:url" content="https://imne.ao/"', $home);
        self::assertStringContainsString('rel="canonical" href="https://imne.ao/"', $home);

        $cultos = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/cultos'])
        )->body;

        self::assertStringContainsString('property="og:url" content="https://imne.ao/cultos"', $cultos);
        self::assertStringContainsString('rel="canonical" href="https://imne.ao/cultos"', $cultos);
        self::assertStringContainsString('Cultos e Horários | IMNE', $cultos);
    }

    public function testDeployWorkflowAndSpecExist(): void
    {
        self::assertFileExists($this->projectRoot . '/.github/workflows/ci-deploy.yml');
        self::assertFileExists($this->projectRoot . '/docs/deploy-hostinger.md');

        $workflow = (string) file_get_contents($this->projectRoot . '/.github/workflows/ci-deploy.yml');
        self::assertStringContainsString('HOSTINGER_SSH_KEY', $workflow);
        self::assertStringContainsString('deploy_website_igreja.sh', $workflow);
        self::assertStringContainsString("branches: [ main ]", $workflow);
    }
}
