<?php

declare(strict_types=1);

use Imne\Website\Support\WhatsApp;

/**
 * Escola Cristã Nova Esperança — projecto social mantido pela IMNE.
 * O caminho /escola-infantil mantém-se por compatibilidade com ligações antigas.
 *
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$fotos = array_column($dados['galeria'] ?? [], null, 'slug');
$escola = $dados['projetos_vinculados'][0] ?? [];
$portal = (string) ($escola['url_portal'] ?? 'https://social.imne.ao/');
$telefone = (string) ($dados['contato']['whatsapp'] ?? '+244 930 561 688');
$visita = WhatsApp::link($telefone, 'Olá! Gostaria de agendar uma visita à Escola Cristã Nova Esperança, no Bairro Kifangondo.');

$destaques = [
    ['titulo' => 'Da iniciação à 4ª classe', 'texto' => 'Ensino primário para as crianças do Bairro Kifangondo, com educadoras locais e acompanhamento pedagógico.'],
    ['titulo' => 'Merenda diária', 'texto' => 'Pão fresco, sopa e feijão todos os dias: para muitas crianças, é a principal refeição do dia.'],
    ['titulo' => 'Gestão transparente', 'texto' => 'Prestação pública de contas e relatórios regulares para padrinhos e parceiros.'],
];
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'titulo-escola',
    'sobretitulo' => 'Projecto social da IMNE',
    'titulo' => $route->title,
    'descricao' => (string) ($escola['descricao'] ?? $route->description),
    'extra' => '<p><a class="btn-primario" href="' . $e($portal) . '" rel="noopener noreferrer" target="_blank">Apadrinhar uma criança<span class="sr-only"> (abre numa nova janela)</span></a></p>',
    'foto' => $fotos['coral-infantil-celebracao'] ?? null,
]) ?>

<section aria-labelledby="titulo-escola-destaques" class="container-site py-10 sm:py-14">
    <h2 id="titulo-escola-destaques" class="titulo-secao">O que a escola oferece</h2>
    <ul class="mt-6 grid gap-4 md:grid-cols-3">
        <?php foreach ($destaques as $destaque): ?>
            <li class="cartao conteudo">
                <h3 class="text-lg"><?= $e($destaque['titulo']) ?></h3>
                <p class="text-tinta-600"><?= $e($destaque['texto']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section aria-labelledby="titulo-escola-apoio" class="bg-branco">
    <div class="container-site conteudo py-10 sm:py-14">
        <h2 id="titulo-escola-apoio" class="titulo-secao">Como apoiar</h2>
        <p class="max-w-prose text-lg text-tinta-600">Os planos de apadrinhamento, a prestação de contas e o andamento das obras estão no portal da escola. Também pode contribuir pelos canais da igreja ou marcar uma visita.</p>
        <div class="flex flex-col gap-3 sm:flex-row">
            <a class="btn-primario" href="<?= $e($portal) ?>" rel="noopener noreferrer" target="_blank">Ver planos de apadrinhamento<span class="sr-only"> (abre numa nova janela)</span></a>
            <a class="btn-secundario" href="/contribuir">Contribuir pela igreja</a>
            <a class="btn-whatsapp" href="<?= $e($visita) ?>" rel="noopener noreferrer">Agendar uma visita</a>
        </div>
    </div>
</section>
