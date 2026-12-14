<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Garante que os tokens do guia de estilo (WDLC Fase 3) cumprem WCAG AA
 * e as restrições de leveza para redes móveis 3G.
 */
final class DesignTokensTest extends TestCase
{
    private const SOURCE_CSS = '/resources/css/app.css';
    private const BUILT_CSS = '/public/assets/css/app.css';
    private const MAX_BUILT_CSS_BYTES = 40_960;

    /** @var array<string, string>|null */
    private static ?array $tokens = null;

    /**
     * @return array<string, string> nome do token => hex
     */
    private static function tokens(): array
    {
        if (self::$tokens === null) {
            $css = (string) file_get_contents(dirname(__DIR__, 2) . self::SOURCE_CSS);
            preg_match_all('/--color-([a-z0-9-]+):\s*(#[0-9A-Fa-f]{6})\s*;/', $css, $matches, PREG_SET_ORDER);

            self::$tokens = [];
            foreach ($matches as [, $name, $hex]) {
                self::$tokens[$name] = strtoupper($hex);
            }
        }

        return self::$tokens;
    }

    private static function relativeLuminance(string $hex): float
    {
        $channels = array_map(
            static function (int $offset) use ($hex): float {
                $value = hexdec(substr(ltrim($hex, '#'), $offset, 2)) / 255;

                return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
            },
            [0, 2, 4],
        );

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private static function contrastRatio(string $foreground, string $background): float
    {
        $a = self::relativeLuminance($foreground);
        $b = self::relativeLuminance($background);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }

    public function testLogoBrandColorsArePresentInTheme(): void
    {
        $tokens = self::tokens();

        self::assertSame('#E62E2B', $tokens['fogo-500'] ?? null, 'Vermelho do logotipo deve existir como token.');
        self::assertSame('#15100E', $tokens['tinta-900'] ?? null, 'Preto do logotipo deve existir como token.');
        self::assertSame('#C8201D', $tokens['fogo-600'] ?? null, 'Cor primária de ação deve ser fogo-600.');
    }

    /**
     * Pares de texto/fundo efetivamente usados nos layouts (docs/guia-de-estilo.md §2.1).
     *
     * @return iterable<string, array{string, string}>
     */
    public static function readingPairsProvider(): iterable
    {
        yield 'texto principal em cartão' => ['tinta-900', 'branco'];
        yield 'texto principal na página' => ['tinta-900', 'marmore-50'];
        yield 'texto secundário' => ['tinta-600', 'marmore-50'];
        yield 'texto secundário em cartão' => ['tinta-600', 'branco'];
        yield 'legendas' => ['tinta-500', 'marmore-50'];
        yield 'botão primário' => ['branco', 'fogo-600'];
        yield 'botão primário hover' => ['branco', 'fogo-700'];
        yield 'links e sobretítulos' => ['fogo-600', 'marmore-50'];
        yield 'links em cartão' => ['fogo-600', 'branco'];
        yield 'selos e menu ativo' => ['fogo-700', 'fogo-50'];
        yield 'títulos do rodapé' => ['branco', 'tinta-900'];
        yield 'texto do rodapé' => ['pedra-300', 'tinta-900'];
        yield 'links do rodapé' => ['fogo-300', 'tinta-900'];
    }

    #[DataProvider('readingPairsProvider')]
    public function testReadingPairsMeetWcagAa(string $foreground, string $background): void
    {
        $tokens = self::tokens();
        self::assertArrayHasKey($foreground, $tokens);
        self::assertArrayHasKey($background, $tokens);

        $ratio = self::contrastRatio($tokens[$foreground], $tokens[$background]);

        self::assertGreaterThanOrEqual(
            4.5,
            $ratio,
            sprintf('%s sobre %s tem contraste %.2f:1 (< 4,5:1 WCAG AA).', $foreground, $background, $ratio),
        );
    }

    public function testLogoRedIsOnlySuitableForLargeTextOrDecorativeUse(): void
    {
        $tokens = self::tokens();
        $ratio = self::contrastRatio($tokens['branco'], $tokens['fogo-500']);

        self::assertGreaterThanOrEqual(3.0, $ratio, 'fogo-500 deve atingir ao menos 3:1 para UI e texto grande.');
        self::assertLessThan(4.5, $ratio, 'Se fogo-500 passar a ≥ 4,5:1, atualizar o guia de estilo.');
    }

    public function testThemeUsesSystemFontStackWithoutWebFonts(): void
    {
        $css = (string) file_get_contents(dirname(__DIR__, 2) . self::SOURCE_CSS);

        self::assertMatchesRegularExpression('/--font-sans:\s*-apple-system,\s*BlinkMacSystemFont,\s*"Segoe UI",\s*Roboto/', $css);
        self::assertStringNotContainsString('@font-face', $css);
        self::assertStringNotContainsString('fonts.googleapis', $css);
        self::assertStringContainsString('--color-*: initial', $css, 'Paletas padrão do Tailwind devem estar desativadas.');
    }

    public function testBuiltStylesheetExistsAndRespectsWeightBudget(): void
    {
        $builtCss = dirname(__DIR__, 2) . self::BUILT_CSS;
        self::assertFileExists($builtCss, 'Execute "npm run build:css" e versione public/assets/css/app.css.');

        $size = (int) filesize($builtCss);
        self::assertLessThanOrEqual(self::MAX_BUILT_CSS_BYTES, $size, "CSS compilado com {$size} bytes excede o orçamento 3G.");

        $content = (string) file_get_contents($builtCss);
        self::assertStringNotContainsString('@font-face', $content);
        self::assertStringNotContainsString("\n\n", $content, 'O CSS publicado deve estar minificado.');

        foreach (['.btn-primario', '.cartao', '.container-site', '.bg-fogo-600'] as $selector) {
            self::assertStringContainsString($selector, $content, "CSS compilado desatualizado: falta {$selector}.");
        }
    }
}
