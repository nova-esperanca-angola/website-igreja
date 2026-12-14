<?php

declare(strict_types=1);

/**
 * Dízimos, ofertas e apoio missionário.
 * Só são exibidos canais com "verificado": true em docs/dados-institucionais.json (contribuicoes).
 *
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 */
$contribuicoes = $dados['contribuicoes'] ?? [];
$canais = array_values(array_filter(
    $contribuicoes['canais'] ?? [],
    static fn (array $canal): bool => ($canal['verificado'] ?? false) === true,
));
$multicaixa = array_values(array_filter($canais, static fn (array $c): bool => $c['tipo'] === 'multicaixa_express'));
$bancos = array_values(array_filter($canais, static fn (array $c): bool => $c['tipo'] === 'transferencia'));
$titular = (string) ($contribuicoes['titular'] ?? '');
$whatsapp = (string) ($contribuicoes['comprovativo_whatsapp'] ?? '+244 930 561 688');
$whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $whatsapp);
?>
<section aria-labelledby="titulo-contribuir" class="bg-branco">
    <div class="container-site conteudo py-10 sm:py-14">
        <p class="sobretitulo">Dízimos e ofertas</p>
        <h1 id="titulo-contribuir" class="text-3xl sm:text-4xl"><?= $e($route->title) ?></h1>
        <p class="max-w-prose text-lg text-tinta-600"><?= $e($route->description) ?></p>
        <blockquote class="max-w-prose border-l-4 border-fogo-600 pl-4 text-tinta-600 italic">
            «Cada um contribua segundo propôs no seu coração; não com tristeza, ou por necessidade; porque Deus ama ao que dá com alegria.»
            <span class="mt-1 block text-sm font-semibold not-italic">2 Coríntios 9:7</span>
        </blockquote>
    </div>
</section>

<section aria-labelledby="titulo-canais" class="container-site py-10 sm:py-14">
    <h2 id="titulo-canais" class="titulo-secao">Como contribuir</h2>
    <p class="mt-2 max-w-prose text-tinta-600">
        Titular de todas as contas: <strong class="text-tinta-900"><?= $e($titular) ?></strong>.
        Moeda: <?= $e((string) ($contribuicoes['moeda'] ?? 'Kwanza (AOA / Kz)')) ?>.
    </p>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($multicaixa as $canal): ?>
            <article class="cartao conteudo border-t-4 border-t-fogo-600">
                <h3 class="text-lg"><?= $e((string) $canal['nome']) ?></h3>
                <p class="text-sm text-tinta-600">Pagamento imediato pelo telemóvel, para o número:</p>
                <p class="text-2xl font-extrabold tracking-wide tabular-nums select-all"><?= $e((string) $canal['numero']) ?></p>
            </article>
        <?php endforeach; ?>

        <?php foreach ($bancos as $banco): ?>
            <article class="cartao conteudo">
                <h3 class="text-lg"><?= $e((string) $banco['nome']) ?></h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-tinta-600">IBAN</dt>
                        <dd class="text-base font-bold tabular-nums select-all"><?= $e((string) $banco['iban']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-tinta-600">Número da conta</dt>
                        <dd class="font-semibold tabular-nums select-all"><?= $e((string) $banco['conta']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-tinta-600">SWIFT/BIC (transferências do exterior)</dt>
                        <dd class="font-semibold select-all"><?= $e((string) $banco['swift']) ?></dd>
                    </div>
                </dl>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-2">
        <div class="cartao conteudo">
            <h3 class="text-lg">Envie o comprovativo</h3>
            <p class="text-tinta-600">Depois da transferência, envie o comprovativo pelo WhatsApp e indique se é <strong class="text-tinta-900">dízimo</strong>, <strong class="text-tinta-900">oferta</strong> ou <strong class="text-tinta-900">apoio missionário</strong>.</p>
            <p><a class="btn-whatsapp" href="<?= $e($whatsappUrl) ?>" rel="noopener noreferrer">Enviar comprovativo · <?= $e($whatsapp) ?></a></p>
        </div>
        <div class="cartao conteudo">
            <h3 class="text-lg">Doadores no exterior</h3>
            <p class="text-tinta-600">Use o IBAN e o código SWIFT/BIC acima. A liquidação é feita em Kwanzas; valores enviados noutra moeda são convertidos ao câmbio do dia.</p>
            <p class="text-tinta-600">Para apadrinhar uma criança da Escola Cristã Nova Esperança, visite <a class="link" href="<?= $e((string) ($contribuicoes['fonte'] ?? 'https://social.imne.ao/')) ?>" rel="noopener noreferrer">social.imne.ao</a>.</p>
        </div>
    </div>
</section>
