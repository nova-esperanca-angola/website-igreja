<?php

declare(strict_types=1);

/**
 * Layout HTML5 mínimo (esqueleto estrutural da Fase 2).
 * Estilização visual Tailwind CSS e partials modulares serão implementados nas Fases 3 e 5.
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
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> | <?= $e($shortName) ?></title>
    <meta name="description" content="<?= $e($pageDescription) ?>">
</head>
<body>
    <header>
        <p><a href="/"><?= $e($siteName) ?> (<?= $e($shortName) ?>)</a></p>
        <nav aria-label="Navegação principal">
            <ul>
                <?php foreach ($navRoutes as $navRoute): ?>
                    <?php if ($navRoute->inNav): ?>
                        <li>
                            <a href="<?= $e($navRoute->path) ?>"<?= $currentPath === $navRoute->path ? ' aria-current="page"' : '' ?><?= $navRoute->highlight ? ' data-highlight="true"' : '' ?>><?= $e($navRoute->title) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <main id="conteudo-principal">
        <?= $content ?>
    </main>

    <footer>
        <p><?= $e($siteName) ?> — Bairro Kifangondo, Província de Ícolo e Bengo, Angola.</p>
        <p>WhatsApp / Telefone: +244 930 561 688</p>
    </footer>
</body>
</html>
