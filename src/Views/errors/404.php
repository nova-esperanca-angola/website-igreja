<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="erro-404">
    <h1 id="erro-404">Página não encontrada (404)</h1>
    <p>O endereço <code><?= $e($requestedPath) ?></code> não corresponde a nenhuma página do portal.</p>
    <p><a href="/">Voltar para a Página Inicial</a></p>
</section>
