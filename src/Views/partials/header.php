<?php

declare(strict_types=1);

/**
 * Cabeçalho fixo: atalho de acessibilidade, logótipo e navegação principal.
 *
 * @var string $siteName
 * @var list<\Imne\Website\Routing\Route> $navRoutes
 * @var string $currentPath
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
?>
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

    <?= $partial('navbar', ['navRoutes' => $navRoutes, 'currentPath' => $currentPath]) ?>
</header>
