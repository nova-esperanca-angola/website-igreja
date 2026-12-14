<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-escola">
    <h1 id="titulo-escola"><?= $e($route->title) ?></h1>
    <p><?= $e($route->description) ?></p>
    <p>
        <a href="https://escola.novaesperanca.ao" rel="noopener noreferrer" target="_blank">
            Acessar o Portal da Escola Infantil Nova Esperança
        </a>
    </p>
</section>
