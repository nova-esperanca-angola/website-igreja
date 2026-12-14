<?php

declare(strict_types=1);

use Imne\Website\Support\WhatsApp;

/**
 * Rodapé institucional: identidade, localização e contacto (telefone e WhatsApp).
 *
 * @var string $siteName
 * @var string $shortName
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 */
$contato = $dados['contato'] ?? [];
$localizacao = $dados['localizacao'] ?? [];
$telefone = (string) ($contato['whatsapp'] ?? '+244 930 561 688');
$mapa = (string) ($localizacao['links_mapa']['google_maps'] ?? '');
?>
<footer class="bg-tinta-900 text-pedra-300">
    <div class="container-site grid gap-8 py-10 sm:grid-cols-2 lg:grid-cols-3">
        <div>
            <p class="text-lg font-extrabold text-branco uppercase"><?= $e($siteName) ?></p>
            <p class="mt-2">Uma igreja viva, proclamando esperança e servindo à comunidade em amor.</p>
            <p class="mt-2 text-sm">Associada à Convenção Batista Nacional (CBN - Brasil).</p>
        </div>
        <div>
            <h2 class="text-base font-bold text-branco">Onde estamos</h2>
            <p class="mt-2">Bairro <?= $e((string) ($localizacao['bairro'] ?? 'Kifangondo')) ?>, Província de <?= $e((string) ($localizacao['provincia'] ?? 'Ícolo e Bengo')) ?>, <?= $e((string) ($localizacao['pais'] ?? 'Angola')) ?>.</p>
            <?php if ($mapa !== ''): ?>
                <p class="mt-2"><a class="font-semibold text-fogo-300 underline underline-offset-2 hover:text-branco" href="<?= $e($mapa) ?>" rel="noopener noreferrer">Ver no mapa</a></p>
            <?php endif; ?>
        </div>
        <div>
            <h2 class="text-base font-bold text-branco">Fale connosco</h2>
            <p class="mt-2">WhatsApp / Telefone: <a class="font-semibold text-branco underline underline-offset-2" href="tel:<?= $e((string) preg_replace('/[^\d+]/', '', $telefone)) ?>"><?= $e($telefone) ?></a></p>
            <p class="mt-4"><a class="btn-primario" href="<?= $e(WhatsApp::link($telefone)) ?>" rel="noopener noreferrer">Conversar no WhatsApp</a></p>
        </div>
    </div>
    <div class="border-t border-tinta-800">
        <p class="container-site py-4 text-sm">© <?= date('Y') ?> <?= $e($siteName) ?> (<?= $e($shortName) ?>). Todos os direitos reservados.</p>
    </div>
</footer>
