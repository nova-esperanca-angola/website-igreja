<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var list<string> $allowedMethods
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="erro-405">
    <h1 id="erro-405">Método não permitido (405)</h1>
    <p>O método HTTP enviado para <code><?= $e($requestedPath) ?></code> não é suportado neste endereço.</p>
    <p>Métodos permitidos: <code><?= $e(implode(', ', $allowedMethods)) ?></code>.</p>
    <p><a href="/">Voltar para a Página Inicial</a></p>
</section>
