<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-contribuir">
    <h1 id="titulo-contribuir"><?= $e($route->title) ?></h1>
    <p><?= $e($route->description) ?></p>
</section>
