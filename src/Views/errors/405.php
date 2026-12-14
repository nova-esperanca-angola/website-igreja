<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var list<string> $allowedMethods
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'erro-405',
    'sobretitulo' => 'Erro 405',
    'titulo' => 'Método não permitido (405)',
    'extra' => '<p>O método HTTP enviado para <code>' . $e($requestedPath) . '</code> não é suportado neste endereço.</p>'
        . '<p>Métodos permitidos: <code>' . $e(implode(', ', $allowedMethods)) . '</code>.</p>'
        . '<p><a class="btn-primario" href="/">Voltar para a Página Inicial</a></p>',
]) ?>
