<?php

declare(strict_types=1);

/**
 * Navegação principal. Sem JavaScript o menu fica sempre visível;
 * com JavaScript, no telemóvel abre e fecha pelo botão "Menu" do cabeçalho.
 *
 * @var list<\Imne\Website\Routing\Route> $navRoutes
 * @var string $currentPath
 * @var callable(string): string $e
 */
?>
<nav id="menu-principal" aria-label="Navegação principal" class="container-site pb-3 lg:pb-0 [.js_&]:hidden [.js_&.aberto]:block lg:[.js_&]:block">
    <ul class="flex flex-col gap-1 lg:flex-row lg:flex-wrap lg:items-center lg:gap-2 lg:pb-3">
        <?php foreach ($navRoutes as $navRoute): ?>
            <?php if (!$navRoute->inNav) { continue; } ?>
            <?php $isCurrent = $currentPath === $navRoute->path; ?>
            <li>
                <a href="<?= $e($navRoute->path) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?><?= $navRoute->highlight ? ' data-highlight="true"' : '' ?>
                   class="flex min-h-11 items-center rounded-lg px-3 font-semibold no-underline transition-colors <?= $isCurrent ? 'bg-fogo-50 text-fogo-700' : 'text-tinta-900 hover:bg-marmore-100' ?><?= $navRoute->highlight ? ' lg:border-2 lg:border-fogo-600' : '' ?>"><?= $e($navRoute->title) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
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
