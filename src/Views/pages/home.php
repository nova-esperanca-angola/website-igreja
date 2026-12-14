<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-home">
    <h1 id="titulo-home"><?= $e($route->title) ?> — Igreja Missionária Nova Esperança</h1>
    <p><?= $e($route->description) ?></p>
    <p>Uma igreja viva, proclamando esperança e servindo à comunidade em amor.</p>
</section>
