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
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'titulo-cultos',
    'sobretitulo' => 'Venha adorar connosco',
    'titulo' => $route->title,
    'descricao' => $route->description,
    'paragrafos' => ['Encontros presenciais no templo sede no Bairro Kifangondo, Província de Ícolo e Bengo, Angola.'],
    'foto' => $fotos['culto-celebracao-louvor'] ?? null,
]) ?>

<section aria-labelledby="titulo-horarios" class="container-site py-10 sm:py-14">
    <h2 id="titulo-horarios" class="titulo-secao">Horários</h2>
    <ul class="mt-6 grid gap-4 md:grid-cols-3">
        <?php foreach ($cultos as $culto): ?>
            <?= $partial('cartao-culto', ['culto' => $culto]) ?>
        <?php endforeach; ?>
    </ul>
</section>

<?= $partial('local-encontro', ['dados' => $dados]) ?>
