<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-contato" class="container-site conteudo py-10 sm:py-14">
    <h1 id="titulo-contato" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
    <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
    <p>Telefone / WhatsApp: +244 930 561 688 | E-mail: secretaria@novaesperanca.ao</p>
</section>
