<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$fotos = array_column($dados['galeria'] ?? [], null, 'slug');
$ministerios = $dados['ministerios'] ?? [];
$escola = $dados['projetos_vinculados'][0] ?? [];
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'titulo-ministerios',
    'sobretitulo' => 'Servir juntos',
    'titulo' => $route->title,
    'descricao' => $route->description,
    'paragrafos' => ['Cada ministério é um lugar para servir, aprender e crescer na fé. Venha conhecer e encontre o seu lugar na família Nova Esperança.'],
    'foto' => $fotos['coral-das-mamas'] ?? null,
]) ?>

<section aria-labelledby="titulo-lista-ministerios" class="container-site py-10 sm:py-14">
    <h2 id="titulo-lista-ministerios" class="titulo-secao">Os nossos ministérios</h2>
    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($ministerios as $ministerio): ?>
            <?= $partial('cartao-ministerio', ['ministerio' => $ministerio]) ?>
        <?php endforeach; ?>
    </div>
    <p class="mt-8"><a class="btn-secundario" href="/contato">Quero servir num ministério</a></p>
</section>

<?php if ($escola !== []): ?>
    <?= $partial('banner-escola', ['escola' => $escola]) ?>
<?php endif; ?>
