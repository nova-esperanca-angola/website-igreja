<?php

declare(strict_types=1);

/**
 * @var string $requestedPath
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'erro-404',
    'sobretitulo' => 'Erro 404',
    'titulo' => 'Página não encontrada (404)',
    'extra' => '<p>O endereço <code>' . $e($requestedPath) . '</code> não corresponde a nenhuma página do portal.</p>'
        . '<p class="flex flex-col gap-3 sm:flex-row"><a class="btn-primario" href="/">Voltar para a Página Inicial</a>'
        . '<a class="btn-secundario" href="/cultos">Ver horários dos cultos</a></p>',
]) ?>
