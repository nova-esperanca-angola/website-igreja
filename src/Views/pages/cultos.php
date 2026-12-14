<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$fotos = array_column($dados['galeria'] ?? [], null, 'slug');
$cultos = $dados['cultos'] ?? [];
$localizacao = $dados['localizacao'] ?? [];
$mapa = (string) ($localizacao['links_mapa']['google_maps'] ?? '');
?>
<section aria-labelledby="titulo-cultos" class="bg-branco">
    <div class="container-site grid items-center gap-8 py-10 sm:py-14 lg:grid-cols-2">
        <div class="conteudo">
            <p class="sobretitulo">Venha adorar connosco</p>
            <h1 id="titulo-cultos" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
            <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
            <p>Encontros presenciais no templo sede no Bairro Kifangondo, Província de Ícolo e Bengo, Angola.</p>
        </div>
        <?php if (isset($fotos['culto-celebracao-louvor'])): ?>
            <?= $partial('foto', [
                'foto' => $fotos['culto-celebracao-louvor'],
                'prioridade' => true,
                'sizes' => '(min-width: 1024px) 50vw, 100vw',
                'comLegenda' => true,
            ]) ?>
        <?php endif; ?>
    </div>
</section>

<section aria-labelledby="titulo-horarios" class="container-site py-10 sm:py-14">
    <h2 id="titulo-horarios" class="titulo-secao">Horários</h2>
    <ul class="mt-6 grid gap-4 md:grid-cols-3">
        <?php foreach ($cultos as $culto): ?>
            <?php $destaque = (bool) ($culto['destaque'] ?? false); ?>
            <li class="cartao flex gap-4<?= $destaque ? ' border-t-4 border-t-fogo-600' : '' ?>">
                <div class="flex w-24 shrink-0 flex-col items-center justify-center rounded-lg py-3 <?= $destaque ? 'bg-fogo-600 text-branco' : 'bg-fogo-50 text-fogo-700' ?>">
                    <span class="text-xs font-bold uppercase"><?= $e((string) $culto['dia_semana']) ?></span>
                    <span class="text-xl font-extrabold tabular-nums"><?= $e((string) $culto['horario_inicio']) ?></span>
                </div>
                <div class="conteudo">
                    <h3 class="text-lg"><?= $e((string) $culto['nome']) ?></h3>
                    <p class="text-sm text-tinta-600"><time><?= $e((string) $culto['horario_inicio']) ?></time> às <time><?= $e((string) $culto['horario_fim']) ?></time> · <?= $e((string) $culto['publico_alvo']) ?></p>
                    <?php if ($destaque): ?><span class="selo">Ideal para visitantes</span><?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section aria-labelledby="titulo-endereco" class="bg-branco">
    <div class="container-site grid gap-6 py-10 sm:py-14 md:grid-cols-2 md:items-center">
        <div class="conteudo">
            <h2 id="titulo-endereco" class="titulo-secao">Onde nos encontramos</h2>
            <p class="text-lg">Templo sede · Bairro <?= $e((string) ($localizacao['bairro'] ?? 'Kifangondo')) ?>, Província de <?= $e((string) ($localizacao['provincia'] ?? 'Ícolo e Bengo')) ?>, <?= $e((string) ($localizacao['pais'] ?? 'Angola')) ?>.</p>
            <p class="text-tinta-600">Precisa de ajuda para chegar? Fale connosco pelo WhatsApp e indicamos o caminho.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row md:justify-end">
            <?php if ($mapa !== ''): ?>
                <a class="btn-primario" href="<?= $e($mapa) ?>" rel="noopener noreferrer">Abrir no mapa</a>
            <?php endif; ?>
            <a class="btn-whatsapp" href="https://wa.me/244930561688" rel="noopener noreferrer">Pedir indicações</a>
        </div>
    </div>
</section>
