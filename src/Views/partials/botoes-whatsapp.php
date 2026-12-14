<?php

declare(strict_types=1);

use Imne\Website\Support\WhatsApp;

/**
 * Botões que abrem o WhatsApp da igreja com uma mensagem já escrita.
 * Substituem o formulário de contacto: nada é enviado ao servidor do site.
 *
 * @var string $telefone
 * @var list<array{rotulo: string, descricao?: string, mensagem: string}> $pedidos
 * @var callable(string): string $e
 */
?>
<ul class="grid gap-4 md:grid-cols-3">
    <?php foreach ($pedidos as $pedido): ?>
        <li class="cartao flex flex-col gap-4">
            <div class="conteudo flex-1">
                <h3 class="text-lg"><?= $e($pedido['rotulo']) ?></h3>
                <?php if (($pedido['descricao'] ?? '') !== ''): ?>
                    <p class="text-sm text-tinta-600"><?= $e((string) $pedido['descricao']) ?></p>
                <?php endif; ?>
            </div>
            <a class="btn-whatsapp" href="<?= $e(WhatsApp::link($telefone, $pedido['mensagem'])) ?>" rel="noopener noreferrer" data-pedido="<?= $e($pedido['rotulo']) ?>">Enviar pelo WhatsApp</a>
        </li>
    <?php endforeach; ?>
</ul>
