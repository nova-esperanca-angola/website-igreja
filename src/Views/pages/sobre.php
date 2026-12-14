<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$instituicao = $dados['instituicao'] ?? [];
$declaracao = $dados['declaracao_fe'] ?? [];
$mensagem = $dados['mensagem_pastoral'] ?? [];
$projecto = $dados['projeto_missao_integral'] ?? [];
$fotos = array_column($dados['galeria'] ?? [], null, 'slug');
?>
<section aria-labelledby="titulo-sobre" class="bg-branco">
    <div class="container-site grid items-center gap-8 py-10 sm:py-14 lg:grid-cols-2">
        <div class="conteudo">
            <p class="sobretitulo">Quem somos</p>
            <h1 id="titulo-sobre" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
            <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
            <p>Associada à <?= $e((string) ($instituicao['afiliacao'] ?? 'Convenção Batista Nacional (CBN - Brasil)')) ?>. Pastor Titular: Pr. Salvador Adão.</p>
        </div>
        <?php if (isset($fotos['templo-sede-fachada'])): ?>
            <?= $partial('foto', [
                'foto' => $fotos['templo-sede-fachada'],
                'prioridade' => true,
                'sizes' => '(min-width: 1024px) 50vw, 100vw',
                'comLegenda' => true,
            ]) ?>
        <?php endif; ?>
    </div>
</section>

<section aria-labelledby="titulo-missao" class="container-site py-10 sm:py-14">
    <h2 id="titulo-missao" class="titulo-secao">Missão, visão e valores</h2>
    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <div class="cartao conteudo">
            <h3 class="text-lg">A nossa missão</h3>
            <p class="text-tinta-600"><?= $e((string) ($instituicao['missao'] ?? '')) ?></p>
        </div>
        <div class="cartao conteudo">
            <h3 class="text-lg">A nossa visão</h3>
            <p class="text-tinta-600"><?= $e((string) ($instituicao['visao'] ?? '')) ?></p>
        </div>
    </div>
    <ul class="mt-4 flex flex-wrap gap-2" aria-label="Valores">
        <?php foreach ($instituicao['valores'] ?? [] as $valor): ?>
            <li class="selo"><?= $e((string) $valor) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section aria-labelledby="titulo-mensagem" class="bg-branco">
    <div class="container-site grid items-start gap-8 py-10 sm:py-14 md:grid-cols-[2fr_3fr] lg:gap-12">
        <?php if (isset($fotos['pastor-salvador-adao-familia'])): ?>
            <div class="mx-auto w-full max-w-sm md:sticky md:top-24">
                <?= $partial('foto', [
                    'foto' => $fotos['pastor-salvador-adao-familia'],
                    'sizes' => '(min-width: 768px) 40vw, 100vw',
                    'comLegenda' => true,
                ]) ?>
            </div>
        <?php endif; ?>
        <article class="conteudo max-w-3xl border-l-4 border-fogo-600 pl-5 sm:pl-8">
            <p class="sobretitulo">Mensagem pastoral</p>
            <h2 id="titulo-mensagem" class="titulo-secao"><?= $e((string) ($mensagem['titulo'] ?? 'Mensagem pastoral')) ?></h2>
            <?php foreach ($mensagem['paragrafos'] ?? [] as $paragrafo): ?>
                <p><?= $e((string) $paragrafo) ?></p>
            <?php endforeach; ?>
            <p class="font-bold"><?= $e((string) ($mensagem['assinatura'] ?? '')) ?><br><span class="font-normal text-tinta-600"><?= $e((string) ($mensagem['cargo'] ?? '')) ?></span></p>
        </article>
    </div>
</section>

<section aria-labelledby="titulo-fe" class="container-site py-10 sm:py-14">
    <div class="mx-auto max-w-3xl conteudo">
        <h2 id="titulo-fe" class="titulo-secao">Declaração de fé</h2>
        <p class="text-lg text-tinta-600"><?= $e((string) ($declaracao['resumo'] ?? '')) ?></p>
        <ol class="space-y-3">
            <?php foreach ($declaracao['doutrinas_centrais'] ?? [] as $indice => $doutrina): ?>
                <?php [$tema, $texto] = array_pad(explode(': ', (string) $doutrina, 2), 2, ''); ?>
                <li class="cartao flex gap-4">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-fogo-50 font-bold text-fogo-700" aria-hidden="true"><?= (int) $indice + 1 ?></span>
                    <p><?php if ($texto !== ''): ?><strong><?= $e($tema) ?>:</strong> <?= $e($texto) ?><?php else: ?><?= $e($tema) ?><?php endif; ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php if ($projecto !== []): ?>
<section aria-labelledby="titulo-projecto" class="border-t border-pedra-200 bg-branco">
    <div class="container-site grid gap-6 py-10 sm:py-14 lg:grid-cols-[1fr_2fr]">
        <div class="conteudo">
            <p class="sobretitulo">Parceria missionária</p>
            <h2 id="titulo-projecto" class="titulo-secao"><?= $e((string) $projecto['nome']) ?></h2>
            <p class="text-sm text-tinta-600"><?= $e((string) ($projecto['agencia'] ?? '')) ?></p>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div class="cartao conteudo">
                <h3 class="text-lg">Visão do projecto</h3>
                <p class="text-tinta-600"><?= $e((string) ($projecto['visao'] ?? '')) ?></p>
            </div>
            <div class="cartao conteudo">
                <h3 class="text-lg">Missão do projecto</h3>
                <p class="text-tinta-600"><?= $e((string) ($projecto['missao'] ?? '')) ?></p>
            </div>
            <p class="md:col-span-2"><a class="btn-secundario" href="<?= $e((string) $projecto['url']) ?>" rel="noopener noreferrer">Conhecer o projecto na JAMI</a></p>
        </div>
    </div>
</section>
<?php endif; ?>
