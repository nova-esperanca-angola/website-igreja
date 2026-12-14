<?php

declare(strict_types=1);

/**
 * @var \Imne\Website\Routing\Route $route
 * @var callable(string): string $e
 */
?>
<section aria-labelledby="titulo-home" class="bg-branco">
    <div class="container-site grid items-center gap-8 py-12 sm:py-16 lg:grid-cols-[3fr_2fr] lg:py-20">
        <div class="conteudo">
            <p class="sobretitulo">Bairro Kifangondo · Ícolo e Bengo</p>
            <h1 id="titulo-home" class="text-3xl sm:text-4xl lg:text-5xl">
                <span class="sr-only"><?= $e($route->title) ?> — </span>Igreja Missionária Nova Esperança
            </h1>
            <p class="max-w-prose text-lg text-tinta-600">Uma igreja viva, proclamando esperança e servindo à comunidade em amor.</p>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <a class="btn-primario" href="/cultos">Ver horários dos cultos</a>
                <a class="btn-secundario" href="/contato">Como chegar</a>
            </div>
        </div>
        <aside aria-labelledby="titulo-domingo" class="cartao border-t-4 border-t-fogo-600">
            <h2 id="titulo-domingo" class="text-lg">Todos os domingos</h2>
            <dl class="mt-3 divide-y divide-pedra-200">
                <div class="flex justify-between gap-4 py-2">
                    <dt>Escola Bíblica Dominical</dt>
                    <dd class="font-bold tabular-nums">08:30</dd>
                </div>
                <div class="flex justify-between gap-4 py-2">
                    <dt>Culto de Celebração</dt>
                    <dd class="font-bold tabular-nums">10:00</dd>
                </div>
            </dl>
            <p class="mt-3 text-sm text-tinta-600">Visitantes são bem-vindos. <a class="link" href="/cultos">Programação completa</a></p>
        </aside>
    </div>
</section>
