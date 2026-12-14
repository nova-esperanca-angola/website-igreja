<?php

declare(strict_types=1);

/**
 * Contacto sem formulário: a igreja não tem e-mail; os pedidos seguem pelo WhatsApp
 * com o texto já escrito (nada é guardado no servidor).
 *
 * @var \Imne\Website\Routing\Route $route
 * @var array<string, mixed> $dados
 * @var callable(string): string $e
 * @var callable(string, array<string, mixed>): string $partial
 */
$telefone = (string) ($dados['contato']['whatsapp'] ?? '+244 930 561 688');
$telefoneLink = (string) preg_replace('/[^\d+]/', '', $telefone);

$pedidos = [
    [
        'rotulo' => 'Pedido de oração',
        'descricao' => 'Partilhe o seu motivo de oração com a equipa pastoral.',
        'mensagem' => 'Olá! Gostaria de deixar um pedido de oração à Igreja Missionária Nova Esperança: ',
    ],
    [
        'rotulo' => 'Quero visitar a igreja',
        'descricao' => 'Indicamos o caminho e recebemo-lo no próximo culto.',
        'mensagem' => 'Olá! Gostaria de visitar a Igreja Missionária Nova Esperança no Bairro Kifangondo. Podem indicar-me o caminho?',
    ],
    [
        'rotulo' => 'Informações',
        'descricao' => 'Ministérios, baptismo, casamentos ou outras dúvidas.',
        'mensagem' => 'Olá! Gostaria de obter informações sobre a Igreja Missionária Nova Esperança.',
    ],
];
?>
<?= $partial('cabecalho-pagina', [
    'id' => 'titulo-contato',
    'sobretitulo' => 'Fale connosco',
    'titulo' => $route->title,
    'descricao' => $route->description,
    'extra' => '<p class="text-lg">Telefone / WhatsApp: <a class="link" href="tel:' . $e($telefoneLink) . '">' . $e($telefone) . '</a></p>',
]) ?>

<section aria-labelledby="titulo-pedidos" class="container-site py-10 sm:py-14">
    <h2 id="titulo-pedidos" class="titulo-secao">Como podemos ajudar?</h2>
    <p class="mt-2 max-w-prose text-tinta-600">Escolha o assunto: o WhatsApp abre com a mensagem já escrita, pronta a completar e enviar.</p>
    <div class="mt-6">
        <?= $partial('botoes-whatsapp', ['telefone' => $telefone, 'pedidos' => $pedidos]) ?>
    </div>
</section>

<?= $partial('local-encontro', ['dados' => $dados, 'comHorarios' => true]) ?>
