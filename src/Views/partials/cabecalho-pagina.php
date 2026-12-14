<?php

declare(strict_types=1);

/**
 * Cabeçalho de página: sobretítulo, H1, descrição e fotografia opcional à direita.
 *
 * @var string $id           id do <h1> (referenciado por aria-labelledby)
 * @var string $titulo
 * @var string $sobretitulo
 * @var string $descricao
 * @var list<string> $paragrafos  texto simples, escapado aqui
 * @var string $extra        HTML já escapado pela view (botões, código), opcional
 * @var array<string, mixed>|null $foto  item de dados.galeria; carregado com prioridade
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$sobretitulo = (string) ($sobretitulo ?? '');
$descricao = (string) ($descricao ?? '');
$paragrafos = $paragrafos ?? [];
$extra = (string) ($extra ?? '');
$foto = $foto ?? null;
?>
<section aria-labelledby="<?= $e($id) ?>" class="bg-branco">
    <div class="container-site grid items-center gap-8 py-10 sm:py-14<?= $foto !== null ? ' lg:grid-cols-2' : '' ?>">
        <div class="conteudo">
            <?php if ($sobretitulo !== ''): ?>
                <p class="sobretitulo"><?= $e($sobretitulo) ?></p>
            <?php endif; ?>
            <h1 id="<?= $e($id) ?>" class="text-3xl sm:text-4xl"><?= $e($titulo) ?></h1>
            <?php if ($descricao !== ''): ?>
                <p class="max-w-prose text-lg text-tinta-600"><?= $e($descricao) ?></p>
            <?php endif; ?>
            <?php foreach ($paragrafos as $paragrafo): ?>
                <p class="max-w-prose"><?= $e((string) $paragrafo) ?></p>
            <?php endforeach; ?>
            <?= $extra ?>
        </div>
        <?php if ($foto !== null): ?>
            <?= $partial('foto', [
                'foto' => $foto,
                'prioridade' => true,
                'sizes' => '(min-width: 1024px) 50vw, 100vw',
                'comLegenda' => true,
            ]) ?>
        <?php endif; ?>
    </div>
</section>
