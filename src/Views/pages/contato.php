<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-contato">
    <h1 id="titulo-contato"><?= $e($route->title) ?></h1>
    <p><?= $e($route->description) ?></p>
    <p>Telefone / WhatsApp: +244 930 561 688 | E-mail: secretaria@novaesperanca.ao</p>
</section>
