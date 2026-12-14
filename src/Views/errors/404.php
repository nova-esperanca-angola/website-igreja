<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="erro-404" class="container-site conteudo py-10 sm:py-14">
    <h1 id="erro-404" class="text-3xl sm:text-4xl">Página não encontrada (404)</h1>
    <p>O endereço <code><?= $e($requestedPath) ?></code> não corresponde a nenhuma página do portal.</p>
    <p><a class="btn-primario" href="/">Voltar para a Página Inicial</a></p>
</section>
