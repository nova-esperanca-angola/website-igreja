<?php

declare(strict_types=1);

/**
 * Banner de destaque da Escola Cristã Nova Esperança (projecto social mantido pela IMNE).
 *
 * @var array<string, mixed> $escola  dados.projetos_vinculados[0]
 * @var bool $comLinkInterno  mostra também "Saber mais" para /escola-infantil
 * @var callable(string): string $e
 */
$comLinkInterno = (bool) ($comLinkInterno ?? true);
$portal = (string) ($escola['url_portal'] ?? 'https://social.imne.ao/');
?>
<section aria-labelledby="titulo-banner-escola" class="bg-fogo-600 text-branco">
    <div class="container-site grid items-center gap-6 py-10 sm:py-12 md:grid-cols-[3fr_2fr]">
        <div class="conteudo">
            <p class="text-sm font-bold tracking-wider text-branco uppercase">Projecto social da IMNE</p>
            <h2 id="titulo-banner-escola" class="titulo-secao text-branco"><?= $e((string) ($escola['nome'] ?? 'Escola Cristã Nova Esperança')) ?></h2>
            <p class="max-w-prose text-lg"><?= $e((string) ($escola['chamada'] ?? '')) ?></p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row md:justify-end">
            <a class="btn-claro" href="<?= $e($portal) ?>" rel="noopener noreferrer" target="_blank">Apadrinhar uma criança<span class="sr-only"> (abre numa nova janela)</span></a>
            <?php if ($comLinkInterno): ?>
                <a class="btn border-2 border-branco text-branco hover:bg-branco hover:text-fogo-700" href="/escola-infantil">Conhecer a escola</a>
            <?php endif; ?>
        </div>
    </div>
</section>
