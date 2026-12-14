<?php

declare(strict_types=1);

/**
 * Layout base mobile-first: <head>, cabeçalho, conteúdo e rodapé.
 * Cabeçalho, navegação e rodapé vivem em partials/ (WDLC Fase 5).
 * Tokens e componentes: resources/css/app.css · Documentação: docs/guia-de-estilo.md
 *
 * @var array<string, mixed> $app
 * @var list<\Imne\Website\Routing\Route> $navRoutes
 * @var string $pageTitle
 * @var string $pageDescription
 * @var string $currentPath
 * @var string $content
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$lang = (string) ($app['lang'] ?? 'pt-AO');
$siteName = (string) ($app['name'] ?? 'Igreja Missionária Nova Esperança');
$shortName = (string) ($app['short_name'] ?? 'IMNE');

// Cache busting do CSS compilado: a versão muda sempre que o arquivo é recompilado.
$cssFile = dirname(__DIR__, 3) . '/public/assets/css/app.css';
$cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '0';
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
    <?= $partial('header', [
        'siteName' => $siteName,
        'navRoutes' => $navRoutes,
        'currentPath' => $currentPath,
    ]) ?>

    <main id="conteudo-principal" class="flex-1">
        <?= $content ?>
    </main>

    <?= $partial('footer', [
        'siteName' => $siteName,
        'shortName' => $shortName,
        'dados' => $dados,
    ]) ?>
</body>
</html>
