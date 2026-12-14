<?php

declare(strict_types=1);

use Imne\Website\Routing\Route;

return [
    new Route(
        name: 'home',
        path: '/',
        methods: ['GET', 'HEAD'],
        title: 'Início',
        description: 'Boas-vindas à Igreja Missionária Nova Esperança (IMNE) no Bairro Kifangondo, Ícolo e Bengo, Angola.',
        view: 'pages/home.php',
        inNav: true,
        highlight: false,
    ),
    new Route(
        name: 'sobre',
        path: '/sobre',
        methods: ['GET', 'HEAD'],
        title: 'Sobre a Igreja',
        description: 'História, missão, declaração de fé associada à CBN e liderança pastoral da IMNE.',
        view: 'pages/sobre.php',
        inNav: true,
        highlight: false,
    ),
    new Route(
        name: 'cultos',
        path: '/cultos',
        methods: ['GET', 'HEAD'],
        title: 'Cultos e Horários',
        description: 'Programação semanal de cultos, estudos bíblicos, endereço no Bairro Kifangondo e orientações de trajecto.',
        view: 'pages/cultos.php',
        inNav: true,
        highlight: false,
    ),
    new Route(
        name: 'ministerios',
        path: '/ministerios',
        methods: ['GET', 'HEAD'],
        title: 'Ministérios',
        description: 'Departamentos activos e actividades da IMNE: Acção Social, EBD, Louvor, Coral das Mamãs, Juventude e Diaconia.',
        view: 'pages/ministerios.php',
        inNav: true,
        highlight: false,
    ),
    new Route(
        name: 'escola_infantil',
        path: '/escola-infantil',
        methods: ['GET', 'HEAD'],
        title: 'Escola Cristã Nova Esperança',
        description: 'Escola comunitária cristã mantida pela IMNE no Bairro Kifangondo: ensino da iniciação à 4ª classe, merenda diária e apadrinhamento.',
        view: 'pages/escola-infantil.php',
        inNav: true,
        highlight: true,
    ),
    new Route(
        name: 'contribuir',
        path: '/contribuir',
        methods: ['GET', 'HEAD'],
        title: 'Contribuir',
        description: 'Orientações sobre dízimos, ofertas voluntárias e apoio missionário à obra em Angola.',
        view: 'pages/contribuir.php',
        inNav: true,
        highlight: false,
    ),
    new Route(
        name: 'contato',
        path: '/contato',
        methods: ['GET', 'HEAD'],
        title: 'Contacto e Localização',
        description: 'Canais oficiais de contacto (telefone e WhatsApp +244 930 561 688) e localização em Kifangondo.',
        view: 'pages/contato.php',
        inNav: true,
        highlight: false,
    ),
];
