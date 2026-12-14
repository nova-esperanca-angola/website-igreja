<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-sobre">
    <h1 id="titulo-sobre"><?= $e($route->title) ?></h1>
    <p><?= $e($route->description) ?></p>
    <p>Associada à Convenção Batista Nacional (CBN - Brasil). Pastor Titular: Pr. Salvador Adão.</p>
</section>
