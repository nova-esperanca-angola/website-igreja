<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var list<string> $allowedMethods
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="erro-405" class="container-site conteudo py-10 sm:py-14">
    <h1 id="erro-405" class="text-3xl sm:text-4xl">Método não permitido (405)</h1>
    <p>O método HTTP enviado para <code><?= $e($requestedPath) ?></code> não é suportado neste endereço.</p>
    <p>Métodos permitidos: <code><?= $e(implode(', ', $allowedMethods)) ?></code>.</p>
    <p><a class="btn-primario" href="/">Voltar para a Página Inicial</a></p>
</section>
