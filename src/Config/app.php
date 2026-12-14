<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$envBasePath = getenv('APP_BASE_PATH');

return [
    'name' => 'Igreja Missionária Nova Esperança',
    'short_name' => 'IMNE',
    'lang' => 'pt-AO',
    'timezone' => 'Africa/Luanda',
    'site_url' => 'https://imne.ao',
    'og_image' => '/assets/img/og-default.jpg',
    'base_path' => is_string($envBasePath) ? $envBasePath : '',
    'views_path' => $projectRoot . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Views',
    'data_file' => $projectRoot . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'dados-institucionais.json',
];
