<?php

declare(strict_types=1);

/**
 * Gera public/assets/img/og-default.jpg a partir da fachada do templo (Open Graph).
 */

$projectRoot = dirname(__DIR__);
$source = $projectRoot . '/public/assets/img/fotos/templo-sede-fachada-960.webp';
$target = $projectRoot . '/public/assets/img/og-default.jpg';

if (!extension_loaded('gd')) {
    fwrite(STDERR, "Extensão GD necessária.\n");
    exit(1);
}

if (!is_file($source)) {
    fwrite(STDERR, "Fonte não encontrada: {$source}\n");
    exit(1);
}

$im = imagecreatefromwebp($source);
if ($im === false) {
    fwrite(STDERR, "Falha ao ler WebP.\n");
    exit(1);
}

$w = imagesx($im);
$h = imagesy($im);
$tw = 1200;
$th = 630;
$out = imagecreatetruecolor($tw, $th);

$srcAspect = $w / $h;
$dstAspect = $tw / $th;

if ($srcAspect > $dstAspect) {
    $nh = $h;
    $nw = (int) round($h * $dstAspect);
    $sx = (int) (($w - $nw) / 2);
    $sy = 0;
} else {
    $nw = $w;
    $nh = (int) round($w / $dstAspect);
    $sx = 0;
    $sy = (int) (($h - $nh) / 2);
}

imagecopyresampled($out, $im, 0, 0, $sx, $sy, $tw, $th, $nw, $nh);
imagejpeg($out, $target, 85);
imagedestroy($im);
imagedestroy($out);

echo 'OK ' . $target . ' (' . filesize($target) . " bytes)\n";
