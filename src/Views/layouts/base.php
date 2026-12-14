<?php

declare(strict_types=1);

/**
 * Layout base mobile-first (WDLC Fase 3 — Guia de Estilo Visual).
 * Tokens e componentes: resources/css/app.css · Documentação: docs/guia-de-estilo.md
 *
 * @var array<string, mixed> $app
 * @var list<\Imne\Website\Routing\Route> $navRoutes
 * @var string $pageTitle
 * @var string $pageDescription
 * @var string $currentPath
 * @var string $content
 * @var callable(string): string $e
 */
$lang = (string) ($app['lang'] ?? 'pt-AO');
$siteName = (string) ($app['name'] ?? 'Igreja Missionária Nova Esperança');
$shortName = (string) ($app['short_name'] ?? 'IMNE');

// Cache busting do CSS compilado: a versão muda sempre que o arquivo é recompilado.
$cssFile = dirname(__DIR__, 3) . '/public/assets/css/app.css';
$cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '0';
$whatsappUrl = 'https://wa.me/244930561688';
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> | <?= $e($shortName) ?></title>
    <meta name="description" content="<?= $e($pageDescription) ?>">
    <meta name="theme-color" content="#C8201D">
    <link rel="icon" href="/assets/img/logo-imne.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= $e($cssVersion) ?>">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
</head>
<body class="flex min-h-screen flex-col">
    <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-full focus:bg-branco focus:px-4 focus:py-2 focus:font-semibold focus:text-tinta-900">Saltar para o conteúdo</a>

    <header class="sticky top-0 z-40 border-b border-pedra-200 bg-branco/95 backdrop-blur">
        <div class="container-site flex min-h-16 items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-3 no-underline" aria-label="<?= $e($siteName) ?> — página inicial">
                <img src="/assets/img/logo-imne.svg" alt="" width="48" height="38" class="h-9 w-auto">
                <span class="flex flex-col leading-tight">
                    <span class="text-xs font-bold tracking-wide text-tinta-900 uppercase sm:text-sm">Igreja Missionária</span>
                    <span class="text-base font-extrabold tracking-tight text-tinta-900 uppercase sm:text-lg">Nova Esperança</span>
                </span>
            </a>

            <button type="button" id="botao-menu" class="hidden min-h-11 min-w-11 items-center justify-center rounded-full border-2 border-tinta-900 px-4 text-sm font-semibold text-tinta-900 [.js_&]:inline-flex lg:[.js_&]:hidden" aria-expanded="false" aria-controls="menu-principal">
                Menu
            </button>
        </div>

        <nav id="menu-principal" aria-label="Navegação principal" class="container-site pb-3 lg:pb-0 [.js_&]:hidden [.js_&.aberto]:block lg:[.js_&]:block">
            <ul class="flex flex-col gap-1 lg:flex-row lg:flex-wrap lg:items-center lg:gap-2 lg:pb-3">
                <?php foreach ($navRoutes as $navRoute): ?>
                    <?php if ($navRoute->inNav): ?>
                        <?php $isCurrent = $currentPath === $navRoute->path; ?>
                        <li>
                            <a href="<?= $e($navRoute->path) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?><?= $navRoute->highlight ? ' data-highlight="true"' : '' ?>
                               class="flex min-h-11 items-center rounded-lg px-3 font-semibold no-underline transition-colors <?= $isCurrent ? 'bg-fogo-50 text-fogo-700' : 'text-tinta-900 hover:bg-marmore-100' ?><?= $navRoute->highlight ? ' lg:border-2 lg:border-fogo-600' : '' ?>"><?= $e($navRoute->title) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <main id="conteudo-principal" class="flex-1">
        <?= $content ?>
    </main>

    <footer class="bg-tinta-900 text-pedra-300">
        <div class="container-site grid gap-8 py-10 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-lg font-extrabold text-branco uppercase"><?= $e($siteName) ?></p>
                <p class="mt-2">Uma igreja viva, proclamando esperança e servindo à comunidade em amor.</p>
                <p class="mt-2 text-sm">Associada à Convenção Batista Nacional (CBN - Brasil).</p>
            </div>
            <div>
                <h2 class="text-base font-bold text-branco">Onde estamos</h2>
                <p class="mt-2">Bairro Kifangondo, Província de Ícolo e Bengo, Angola.</p>
                <p class="mt-2"><a class="font-semibold text-fogo-300 underline underline-offset-2 hover:text-branco" href="https://maps.google.com/?q=-8.761000,13.415000" rel="noopener noreferrer">Ver no mapa</a></p>
            </div>
            <div>
                <h2 class="text-base font-bold text-branco">Fale connosco</h2>
                <p class="mt-2">WhatsApp / Telefone: <a class="font-semibold text-branco underline underline-offset-2" href="tel:+244930561688">+244 930 561 688</a></p>
                <p class="mt-1">E-mail: <a class="font-semibold text-branco underline underline-offset-2" href="mailto:secretaria@novaesperanca.ao">secretaria@novaesperanca.ao</a></p>
                <p class="mt-4"><a class="btn-primario" href="<?= $e($whatsappUrl) ?>" rel="noopener noreferrer">Conversar no WhatsApp</a></p>
            </div>
        </div>
        <div class="border-t border-tinta-800">
            <p class="container-site py-4 text-sm">© <?= date('Y') ?> <?= $e($siteName) ?> (<?= $e($shortName) ?>). Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
    (function () {
        var botao = document.getElementById('botao-menu');
        var menu = document.getElementById('menu-principal');
        if (!botao || !menu) { return; }
        botao.addEventListener('click', function () {
            var aberto = menu.classList.toggle('aberto');
            botao.setAttribute('aria-expanded', aberto ? 'true' : 'false');
            botao.textContent = aberto ? 'Fechar' : 'Menu';
        });
    })();
    </script>
</body>
</html>
