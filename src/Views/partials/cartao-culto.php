<?php

declare(strict_types=1);

/**
 * Cartão de um encontro semanal (dados.cultos[]).
 *
 * @var array{dia_semana: string, horario_inicio: string, horario_fim: string, nome: string, publico_alvo: string, destaque?: bool} $culto
 * @var callable(string): string $e
 */
$destaque = (bool) ($culto['destaque'] ?? false);
?>
<li class="cartao flex gap-4<?= $destaque ? ' border-t-4 border-t-fogo-600' : '' ?>">
    <div class="flex w-24 shrink-0 flex-col items-center justify-center rounded-lg py-3 <?= $destaque ? 'bg-fogo-600 text-branco' : 'bg-fogo-50 text-fogo-700' ?>">
        <span class="text-xs font-bold uppercase"><?= $e((string) $culto['dia_semana']) ?></span>
        <span class="text-xl font-extrabold tabular-nums"><?= $e((string) $culto['horario_inicio']) ?></span>
    </div>
    <div class="conteudo">
        <h3 class="text-lg"><?= $e((string) $culto['nome']) ?></h3>
        <p class="text-sm text-tinta-600"><time><?= $e((string) $culto['horario_inicio']) ?></time> às <time><?= $e((string) $culto['horario_fim']) ?></time> · <?= $e((string) $culto['publico_alvo']) ?></p>
        <?php if ($destaque): ?><span class="selo">Ideal para visitantes</span><?php endif; ?>
    </div>
</li>
