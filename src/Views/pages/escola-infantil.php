<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-escola" class="container-site conteudo py-10 sm:py-14">
    <h1 id="titulo-escola" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
    <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
    <p>
        <a class="btn-primario" href="https://escola.novaesperanca.ao" rel="noopener noreferrer" target="_blank">
            Acessar o Portal da Escola Infantil Nova Esperança
        </a>
    </p>
</section>
