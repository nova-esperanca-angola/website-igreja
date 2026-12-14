<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * WDLC Fase 4 (#4): fotografias em WebP, até 80 KB cada, com texto alternativo descritivo.
 */
final class ImagensOtimizadasTest extends TestCase
{
    private const PESO_MAXIMO = 81_920;
    private const LARGURAS = [480, 960];

    private string $raiz;
    /** @var array<string, mixed> */
    private array $dados;
    /** @var array<string, mixed> */
    private array $manifesto;

    protected function setUp(): void
    {
        $this->raiz = dirname(__DIR__, 2);
        $this->dados = json_decode((string) file_get_contents($this->raiz . '/docs/dados-institucionais.json'), true, 512, JSON_THROW_ON_ERROR);
        $this->manifesto = json_decode((string) file_get_contents($this->raiz . '/resources/imagens/manifesto.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    public function testTodasAsFotosSaoWebpValidasDentroDoLimiteDePeso(): void
    {
        $ficheiros = glob($this->raiz . '/public/assets/img/fotos/*') ?: [];
        self::assertNotEmpty($ficheiros, 'Gere as fotos com: composer images -- "<pasta-dos-originais>"');

        foreach ($ficheiros as $ficheiro) {
            self::assertStringEndsWith('.webp', $ficheiro, 'Só WebP é permitido em public/assets/img/fotos.');

            $cabecalho = (string) file_get_contents($ficheiro, false, null, 0, 12);
            self::assertSame('RIFF', substr($cabecalho, 0, 4), basename($ficheiro) . ' não é RIFF.');
            self::assertSame('WEBP', substr($cabecalho, 8, 4), basename($ficheiro) . ' não é WebP.');
            self::assertLessThanOrEqual(self::PESO_MAXIMO, filesize($ficheiro), basename($ficheiro) . ' excede 80 KB.');
        }
    }

    public function testGaleriaTemFicheirosEAltDescritivo(): void
    {
        $galeria = $this->dados['galeria'] ?? [];
        self::assertNotEmpty($galeria);

        foreach ($galeria as $foto) {
            self::assertGreaterThanOrEqual(15, mb_strlen((string) $foto['alt']), "Alt de {$foto['slug']} é curto demais.");
            self::assertStringNotContainsStringIgnoringCase('imagem de', (string) $foto['alt'], 'O alt deve descrever a cena, não dizer "imagem de".');

            foreach (self::LARGURAS as $largura) {
                $ficheiro = "{$this->raiz}/public/assets/img/fotos/{$foto['slug']}-{$largura}.webp";
                self::assertFileExists($ficheiro);

                $info = getimagesize($ficheiro);
                self::assertIsArray($info);
                self::assertSame($largura, $info[0], "Largura errada em {$foto['slug']}-{$largura}.webp");
            }

            $maior = getimagesize("{$this->raiz}/public/assets/img/fotos/{$foto['slug']}-960.webp");
            self::assertSame([(int) $foto['largura'], (int) $foto['altura']], [$maior[0], $maior[1]], "Dimensões no JSON de {$foto['slug']} não batem com o ficheiro.");
        }
    }

    public function testGaleriaDoJsonEstaSincronizadaComOManifesto(): void
    {
        $doManifesto = array_map(
            static fn (array $f): array => [$f['slug'], $f['alt'], $f['legenda']],
            $this->manifesto['fotos'],
        );
        $doJson = array_map(
            static fn (array $f): array => [$f['slug'], $f['alt'], $f['legenda']],
            $this->dados['galeria'],
        );

        self::assertSame($doManifesto, $doJson);
        self::assertSame(self::LARGURAS, $this->manifesto['larguras']);
        self::assertSame(self::PESO_MAXIMO, $this->manifesto['peso_maximo_bytes']);
    }
}
