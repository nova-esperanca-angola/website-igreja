<?php

declare(strict_types=1);

/**
 * WDLC Fase 4 (#4) — Converte as fotografias originais em WebP optimizado.
 *
 * Uso: php bin/otimizar-imagens.php "<pasta-dos-originais>"
 *
 * Lê resources/imagens/manifesto.json e, para cada foto e cada largura, recorta,
 * desfoca as zonas indicadas (protecção de rostos), redimensiona e grava
 * public/assets/img/fotos/{slug}-{largura}.webp, baixando a qualidade até o
 * ficheiro caber no peso máximo (80 KB).
 */

if (PHP_SAPI !== 'cli') {
    exit(1);
}

if (!function_exists('imagewebp')) {
    fwrite(STDERR, "A extensão GD com suporte WebP é obrigatória.\n");
    exit(1);
}

$origens = $argv[1] ?? '';
if ($origens === '' || !is_dir($origens)) {
    fwrite(STDERR, "Uso: php bin/otimizar-imagens.php \"<pasta-dos-originais>\"\n");
    exit(1);
}

$raiz = dirname(__DIR__);
$manifesto = json_decode((string) file_get_contents($raiz . '/resources/imagens/manifesto.json'), true, 512, JSON_THROW_ON_ERROR);
$destino = $raiz . '/public/assets/img/fotos';
if (!is_dir($destino) && !mkdir($destino, 0775, true) && !is_dir($destino)) {
    fwrite(STDERR, "Não foi possível criar {$destino}\n");
    exit(1);
}

$pesoMaximo = (int) $manifesto['peso_maximo_bytes'];
$falhas = 0;

foreach ($manifesto['fotos'] as $foto) {
    $ficheiro = rtrim($origens, '/\\') . DIRECTORY_SEPARATOR . $foto['origem'];
    $original = @imagecreatefromjpeg($ficheiro);
    if ($original === false) {
        fwrite(STDERR, "[ERRO] Não foi possível ler {$ficheiro}\n");
        $falhas++;
        continue;
    }

    $r = $foto['recorte'];
    $recorte = imagecrop($original, ['x' => $r['x'], 'y' => $r['y'], 'width' => $r['largura'], 'height' => $r['altura']]);
    imagedestroy($original);
    if ($recorte === false) {
        fwrite(STDERR, "[ERRO] Recorte inválido em {$foto['slug']}\n");
        $falhas++;
        continue;
    }

    // Zonas a desfocar, em coordenadas do recorte: reduz a zona a ~1/14 e volta a ampliá-la,
    // o que apaga os traços do rosto de forma irreversível sem o efeito de mosaico.
    foreach ($foto['desfocar'] ?? [] as $zona) {
        $parte = imagecrop($recorte, ['x' => $zona['x'], 'y' => $zona['y'], 'width' => $zona['largura'], 'height' => $zona['altura']]);
        if ($parte === false) {
            continue;
        }
        $pequena = imagescale($parte, max(4, intdiv($zona['largura'], 14)), max(4, intdiv($zona['altura'], 14)), IMG_BILINEAR_FIXED);
        $desfocada = imagescale($pequena, $zona['largura'], $zona['altura'], IMG_BILINEAR_FIXED);
        for ($i = 0; $i < 4; $i++) {
            imagefilter($desfocada, IMG_FILTER_GAUSSIAN_BLUR);
        }
        // Bordas suaves: camadas concêntricas sobrepostas, cada uma mais opaca para o centro.
        $passo = max(2, intdiv(min($zona['largura'], $zona['altura']), 14));
        for ($camada = 0; $camada < 6; $camada++) {
            $inset = $camada * $passo;
            $w = $zona['largura'] - 2 * $inset;
            $h = $zona['altura'] - 2 * $inset;
            if ($w <= 0 || $h <= 0) {
                break;
            }
            $opacidade = $camada === 5 ? 100 : 35;
            imagecopymerge($recorte, $desfocada, $zona['x'] + $inset, $zona['y'] + $inset, $inset, $inset, $w, $h, $opacidade);
        }
        imagedestroy($parte);
        imagedestroy($pequena);
        imagedestroy($desfocada);
    }

    foreach ($manifesto['larguras'] as $largura) {
        $altura = (int) round($largura * $r['altura'] / $r['largura']);
        $redimensionada = imagescale($recorte, $largura, $altura, IMG_BICUBIC);
        $saida = "{$destino}/{$foto['slug']}-{$largura}.webp";

        $gravado = false;
        for ($qualidade = 80; $qualidade >= 40; $qualidade -= 5) {
            imagewebp($redimensionada, $saida, $qualidade);
            clearstatcache(true, $saida);
            if (filesize($saida) <= $pesoMaximo) {
                printf("[OK] %-40s %4dx%-4d q%-3d %6.1f KB\n", basename($saida), $largura, $altura, $qualidade, filesize($saida) / 1024);
                $gravado = true;
                break;
            }
        }
        imagedestroy($redimensionada);

        if (!$gravado) {
            fwrite(STDERR, "[ERRO] {$saida} excede {$pesoMaximo} bytes mesmo com qualidade 40\n");
            $falhas++;
        }
    }

    imagedestroy($recorte);
}

exit($falhas > 0 ? 1 : 0);
