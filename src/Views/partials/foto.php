<?php

declare(strict_types=1);

/**
 * Fotografia responsiva em WebP (WDLC Fase 4).
 * Ficheiros gerados por bin/otimizar-imagens.php: /assets/img/fotos/{slug}-{480|960}.webp
 *
 * @var array{slug: string, alt: string, legenda?: string, largura: int, altura: int} $foto
 * @var bool $prioridade  true apenas para a imagem de destaque visível no primeiro ecrã
 * @var string $sizes
 * @var string $classe
 * @var bool $comLegenda
 * @var callable(string): string $e
 */
$prioridade = (bool) ($prioridade ?? false);
$sizes = (string) ($sizes ?? '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw');
$classe = (string) ($classe ?? '');
$comLegenda = (bool) ($comLegenda ?? false);
$base = '/assets/img/fotos/' . $foto['slug'];
?>
<figure class="overflow-hidden rounded-cartao bg-marmore-100">
    <img
        src="<?= $e($base) ?>-960.webp"
        srcset="<?= $e($base) ?>-480.webp 480w, <?= $e($base) ?>-960.webp 960w"
        sizes="<?= $e($sizes) ?>"
        width="<?= (int) $foto['largura'] ?>"
        height="<?= (int) $foto['altura'] ?>"
        alt="<?= $e($foto['alt']) ?>"
        <?= $prioridade ? 'fetchpriority="high"' : 'loading="lazy"' ?>
        decoding="async"
        class="h-auto w-full object-cover <?= $e($classe) ?>">
    <?php if ($comLegenda && ($foto['legenda'] ?? '') !== ''): ?>
        <figcaption class="px-4 py-3 text-sm text-tinta-600"><?= $e((string) $foto['legenda']) ?></figcaption>
    <?php endif; ?>
</figure>
