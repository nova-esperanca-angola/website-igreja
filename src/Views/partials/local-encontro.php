<?php

declare(strict_types=1);

use Imne\Website\Support\WhatsApp;

/**
 * Secção "Onde nos encontramos": morada, mapa e pedido de indicações pelo WhatsApp.
 *
 * @var array<string, mixed> $dados
 * @var bool $comHorarios  lista os horários dos cultos ao lado da morada
 * @var callable(string): string $e
 */
$comHorarios = (bool) ($comHorarios ?? false);
$localizacao = $dados['localizacao'] ?? [];
$mapa = (string) ($localizacao['links_mapa']['google_maps'] ?? '');
$telefone = (string) ($dados['contato']['whatsapp'] ?? '+244 930 561 688');
$indicacoes = WhatsApp::link($telefone, 'Olá! Gostaria de visitar a Igreja Missionária Nova Esperança no Bairro Kifangondo. Podem indicar-me o caminho?');
?>
<section aria-labelledby="titulo-endereco" class="bg-branco">
    <div class="container-site grid gap-6 py-10 sm:py-14 md:grid-cols-2 md:items-center">
        <div class="conteudo">
            <h2 id="titulo-endereco" class="titulo-secao">Onde nos encontramos</h2>
            <p class="text-lg">Templo sede · Bairro <?= $e((string) ($localizacao['bairro'] ?? 'Kifangondo')) ?>, Província de <?= $e((string) ($localizacao['provincia'] ?? 'Ícolo e Bengo')) ?>, <?= $e((string) ($localizacao['pais'] ?? 'Angola')) ?>.</p>
            <p class="text-tinta-600">Precisa de ajuda para chegar? Fale connosco pelo WhatsApp e indicamos o caminho.</p>
            <div class="flex flex-col gap-3 sm:flex-row">
                <?php if ($mapa !== ''): ?>
                    <a class="btn-primario" href="<?= $e($mapa) ?>" rel="noopener noreferrer">Abrir no mapa</a>
                <?php endif; ?>
                <a class="btn-whatsapp" href="<?= $e($indicacoes) ?>" rel="noopener noreferrer">Pedir indicações</a>
            </div>
        </div>
        <?php if ($comHorarios): ?>
            <div class="cartao border-t-4 border-t-fogo-600">
                <h3 class="text-lg">Horários dos cultos</h3>
                <dl class="mt-3 divide-y divide-pedra-200">
                    <?php foreach ($dados['cultos'] ?? [] as $culto): ?>
                        <div class="flex justify-between gap-4 py-2">
                            <dt><?= $e((string) $culto['dia_semana']) ?></dt>
                            <dd class="font-bold tabular-nums"><?= $e((string) $culto['horario_inicio']) ?> – <?= $e((string) $culto['horario_fim']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endif; ?>
    </div>
</section>
