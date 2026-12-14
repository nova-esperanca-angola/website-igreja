<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$fotos = array_column($dados['galeria'] ?? [], null, 'slug');
$escola = $dados['projetos_vinculados'][0] ?? [];

// Blocos editoriais: cada fotografia acompanha uma mensagem e um caminho para o visitante.
$destaques = [
    [
        'foto' => 'coral-das-mamas',
        'sobretitulo' => 'Comunhão',
        'titulo' => 'Uma família para pertencer',
        'texto' => 'Do Coral das Mamãs à Juventude Nova Esperança, cada ministério é um lugar para servir, aprender e crescer juntos na fé.',
        'link' => '/ministerios',
        'rotulo' => 'Conhecer os ministérios',
    ],
    [
        'foto' => 'coral-infantil-celebracao',
        'sobretitulo' => 'Infância',
        'titulo' => 'As crianças no centro',
        'texto' => 'Na Escola Bíblica Dominical e na Escola Cristã Nova Esperança, cuidamos das crianças do Bairro Kifangondo com ensino, merenda diária e muito amor.',
        'link' => '/escola-infantil',
        'rotulo' => 'Conhecer a Escola Cristã',
    ],
];
?>
<section aria-labelledby="titulo-home" class="bg-branco">
    <div class="container-site grid items-center gap-8 py-12 sm:py-16 lg:grid-cols-[3fr_2fr] lg:py-20">
        <div class="conteudo">
            <p class="sobretitulo">Bairro Kifangondo · Ícolo e Bengo</p>
            <h1 id="titulo-home" class="text-3xl sm:text-4xl lg:text-5xl">
                <span class="sr-only"><?= $e($route->title) ?> — </span>Igreja Missionária Nova Esperança
            </h1>
            <p class="max-w-prose text-lg text-tinta-600">Uma igreja viva, proclamando esperança e servindo à comunidade em amor.</p>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <a class="btn-primario" href="/cultos">Ver horários dos cultos</a>
                <a class="btn-secundario" href="/contato">Como chegar</a>
            </div>
        </div>
        <aside aria-labelledby="titulo-domingo" class="cartao border-t-4 border-t-fogo-600">
            <h2 id="titulo-domingo" class="text-lg">Horários dos cultos</h2>
            <dl class="mt-3 divide-y divide-pedra-200">
                <?php foreach ($dados['cultos'] ?? [] as $culto): ?>
                    <div class="flex justify-between gap-4 py-2">
                        <dt><?= $e((string) $culto['dia_semana']) ?></dt>
                        <dd class="font-bold tabular-nums"><?= $e((string) $culto['horario_inicio']) ?> – <?= $e((string) $culto['horario_fim']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
            <p class="mt-3 text-sm text-tinta-600">Visitantes são bem-vindos. <a class="link" href="/cultos">Programação completa</a></p>
        </aside>
    </div>
</section>

<?php foreach ($destaques as $indice => $destaque): ?>
    <?php if (!isset($fotos[$destaque['foto']])) { continue; } ?>
    <?php $invertido = $indice % 2 === 1; ?>
    <section aria-labelledby="destaque-<?= (int) $indice ?>" class="<?= $invertido ? 'bg-branco' : '' ?>">
        <div class="container-site grid items-center gap-8 py-12 sm:py-16 md:grid-cols-2 lg:gap-16">
            <div class="<?= $invertido ? 'md:order-2' : '' ?>">
                <?= $partial('foto', [
                    'foto' => $fotos[$destaque['foto']],
                    'sizes' => '(min-width: 1152px) 544px, (min-width: 768px) 50vw, 100vw',
                    'classe' => 'aspect-[3/2]',
                ]) ?>
            </div>
            <div class="conteudo">
                <p class="sobretitulo"><?= $e($destaque['sobretitulo']) ?></p>
                <h2 id="destaque-<?= (int) $indice ?>" class="titulo-secao"><?= $e($destaque['titulo']) ?></h2>
                <p class="max-w-prose text-lg text-tinta-600"><?= $e($destaque['texto']) ?></p>
                <p><a class="btn-secundario" href="<?= $e($destaque['link']) ?>"><?= $e($destaque['rotulo']) ?></a></p>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<?php if ($escola !== []): ?>
    <?= $partial('banner-escola', ['escola' => $escola, 'comLinkInterno' => false]) ?>
<?php endif; ?>
