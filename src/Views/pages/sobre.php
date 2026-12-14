<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-sobre" class="container-site conteudo py-10 sm:py-14">
    <h1 id="titulo-sobre" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
    <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
    <p>Associada à Convenção Batista Nacional (CBN - Brasil). Pastor Titular: Pr. Salvador Adão.</p>
</section>
