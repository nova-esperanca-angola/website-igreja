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
        self::assertStringNotContainsString('mailto:', $response->body, 'A igreja não tem e-mail.');
        self::assertStringNotContainsString('@novaesperanca', $response->body);
        self::assertStringNotContainsString('cdn.tailwindcss', $response->body, 'Tailwind deve ser compilado, nunca via CDN.');

        self::assertFileExists($this->projectRoot . '/public/assets/css/app.css');
        self::assertFileExists($this->projectRoot . '/public/assets/img/logo-imne.svg');
    }

    public function testEveryImageHasAltAndInitialImageWeightStaysUnderBudget(): void
    {
        foreach ($this->routes as $route) {
            $body = $this->router->dispatch(
                Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $route->path])
            )->body;

            preg_match_all('/<img\b[^>]*>/s', $body, $images);
            $initialBytes = 0;

            foreach ($images[0] as $img) {
                self::assertMatchesRegularExpression('/\salt="/', $img, "Imagem sem alt em {$route->path}: {$img}");

                if (str_contains($img, '/assets/img/fotos/')) {
                    self::assertDoesNotMatchRegularExpression('/\salt=""/', $img, "Fotografia com alt vazio em {$route->path}.");
                    self::assertMatchesRegularExpression('/\swidth="\d+"/', $img);
                    self::assertMatchesRegularExpression('/\sheight="\d+"/', $img);
                }

                if (!str_contains($img, 'loading="lazy"') && preg_match('/\ssrc="([^"]+)"/', $img, $src) === 1) {
                    $file = $this->projectRoot . '/public' . strtok($src[1], '?');
                    self::assertFileExists($file);
                    $initialBytes += (int) filesize($file);
                }
            }

            self::assertLessThan(200 * 1024, $initialBytes, "Imagens do carregamento inicial de {$route->path} somam {$initialBytes} bytes.");
        }
    }

    public function testSobrePageShowsFaithStatementPastoralMessageAndMissionProject(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/sobre'])
        )->body;

        self::assertStringContainsString('Declaração de fé', $body);
        self::assertStringContainsString('Uma palavra do nosso pastor', $body);
        self::assertStringContainsString('Pr. Salvador Adão', $body);
        self::assertStringContainsString('Projecto Missão Integral Angola', $body);
        self::assertStringContainsString('https://jami.com.br/projeto/projeto-missao-integral-angola/', $body);
        self::assertStringContainsString('templo-sede-fachada-960.webp', $body);
        self::assertStringContainsString('fetchpriority="high"', $body);
        self::assertMatchesRegularExpression('#<img[^>]+pastor-salvador-adao-familia-960\.webp[^>]+loading="lazy"#s', $body, 'A foto da família pastoral deve carregar sob demanda.');
    }

    public function testHomeUsesEditorialPhotoBlocksInsteadOfGallery(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'])
        )->body;

        self::assertStringNotContainsString('Vida em comunidade', $body, 'A página inicial não tem galeria.');
        self::assertStringContainsString('Uma família para pertencer', $body);
        self::assertStringContainsString('As crianças no centro', $body);
        self::assertStringContainsString('coral-das-mamas-960.webp', $body);
        self::assertStringContainsString('coral-infantil-celebracao-960.webp', $body);
        self::assertStringContainsString('href="/ministerios"', $body);
        self::assertSame(2, substr_count($body, 'loading="lazy"'), 'As fotos da página inicial carregam sob demanda.');
        self::assertStringNotContainsString('pastor-salvador-adao-familia', $body);
    }

    public function testScheduleConfirmedByPastorIsShownOnHomeAndCultos(): void
    {
        foreach (['/', '/cultos'] as $path) {
            $body = $this->router->dispatch(
                Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path])
            )->body;

            self::assertStringContainsString('Domingo', $body);
            self::assertStringContainsString('09:00', $body);
            self::assertStringContainsString('13:00', $body);
            self::assertStringContainsString('Terça-feira', $body);
            self::assertStringContainsString('Quinta-feira', $body);
            self::assertStringContainsString('20:00', $body);
            self::assertStringNotContainsString('08:30', $body, 'Horário provisório antigo não deve aparecer.');
        }
    }

    public function testCultosPageHighlightsWorshipPhoto(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/cultos'])
        )->body;

        self::assertMatchesRegularExpression('#<img[^>]+culto-celebracao-louvor-960\.webp[^>]+fetchpriority="high"#s', $body);
    }

    public function testContribuirPageShowsOnlyVerifiedPaymentChannels(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/contribuir'])
        )->body;

        self::assertStringContainsString('Igreja Missionária Nova Esperança - Escola', $body);
        self::assertStringContainsString('Multicaixa Express', $body);
        self::assertStringContainsString('AO06 0005 0000 6972 1564 1019 7', $body);
        self::assertStringContainsString('BCIDAOLU', $body);
        self::assertStringNotContainsString('Banco Atlântico', $body, 'Conta não verificada não pode ser publicada.');
        self::assertStringNotContainsString('5089', $body);
        self::assertStringContainsString('https://wa.me/244930561688', $body);
    }

    public function testEscolaInfantilPageContainsExternalPortalCta(): void
    {
        $response = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/escola-infantil'])
        );

        self::assertSame(200, $response->statusCode);
        self::assertStringContainsString('Escola Cristã Nova Esperança', $response->body);
        self::assertStringContainsString('href="https://social.imne.ao/"', $response->body);
        self::assertStringContainsString('da iniciação à 4ª classe', $response->body);
        self::assertStringNotContainsString('escola.novaesperanca.ao', $response->body, 'O portal antigo não existe.');
    }

    public function testSchoolBannerHighlightsSponsorshipOnHomeAndMinisterios(): void
    {
        foreach (['/', '/ministerios'] as $path) {
            $body = $this->router->dispatch(
                Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path])
            )->body;

            self::assertStringContainsString('id="titulo-banner-escola"', $body, "Banner da Escola em falta em {$path}.");
            self::assertStringContainsString('Apadrinhar uma criança', $body);
            self::assertMatchesRegularExpression('#href="https://social\.imne\.ao/"[^>]*target="_blank"#', $body);
        }
    }

    public function testMinisteriosListsAllMinistriesIncludingCoralDasMamas(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/ministerios'])
        )->body;

        foreach (['Acção Social', 'Escola Bíblica Dominical', 'Louvor e Adoração', 'Coral das Mamãs', 'Juventude Nova Esperança', 'Diaconia'] as $nome) {
            self::assertStringContainsString($nome, $body);
        }
        self::assertSame(6, substr_count($body, 'id="ministerio-'));
        self::assertStringNotContainsString('aos sábados', $body, 'Dia da Juventude por confirmar com o pastor.');
        self::assertStringContainsString('coral-das-mamas-960.webp', $body);
    }

    public function testContactPageOffersPrefilledWhatsAppRequestsInsteadOfForm(): void
    {
        $body = $this->router->dispatch(
            Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/contato'])
        )->body;

        self::assertSame(3, substr_count($body, 'data-pedido="'));
        self::assertStringContainsString('https://wa.me/244930561688?text=Ol%C3%A1%21%20Gostaria%20de%20deixar%20um%20pedido%20de%20ora%C3%A7%C3%A3o', $body);
        self::assertStringContainsString('href="tel:+244930561688"', $body);
        self::assertStringContainsString('Horários dos cultos', $body);
    }

    public function testNoPageContainsAForm(): void
    {
        foreach (['/', '/sobre', '/cultos', '/ministerios', '/escola-infantil', '/contribuir', '/contato'] as $path) {
            $body = $this->router->dispatch(
                Request::fromGlobals(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path])
            )->body;

            self::assertStringNotContainsString('<form', $body, "Sem formulário por decisão do projecto ({$path}).");
            self::assertStringNotContainsString('<input', $body);
        }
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
