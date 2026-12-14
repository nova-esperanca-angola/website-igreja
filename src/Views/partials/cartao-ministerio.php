<?php

declare(strict_types=1);

/**
 * Cartão de ministério (dados.ministerios[]), com fotografia opcional.
 *
 * @var array{slug: string, nome: string, proposito: string, atividades?: list<string>} $ministerio
 * @var array<string, mixed>|null $foto  item de dados.galeria
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$foto = $foto ?? null;
$tituloId = 'ministerio-' . $ministerio['slug'];
?>
<article aria-labelledby="<?= $e($tituloId) ?>" class="cartao flex flex-col gap-4 overflow-hidden<?= $foto !== null ? ' p-0 sm:p-0' : '' ?>">
    <?php if ($foto !== null): ?>
        <?= $partial('foto', [
            'foto' => $foto,
            'sizes' => '(min-width: 1024px) 360px, (min-width: 768px) 50vw, 100vw',
            'classe' => 'aspect-[3/2] rounded-none',
        ]) ?>
    <?php endif; ?>
    <div class="conteudo<?= $foto !== null ? ' px-5 pb-5 sm:px-6 sm:pb-6' : '' ?>">
        <h3 id="<?= $e($tituloId) ?>" class="text-lg"><?= $e((string) $ministerio['nome']) ?></h3>
        <p class="text-tinta-600"><?= $e((string) $ministerio['proposito']) ?></p>
        <?php if (!empty($ministerio['atividades'])): ?>
            <ul class="list-disc space-y-1 pl-5 text-sm">
                <?php foreach ($ministerio['atividades'] as $actividade): ?>
                    <li><?= $e((string) $actividade) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</article>
