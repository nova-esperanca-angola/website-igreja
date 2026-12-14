<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Garante que só dados bancários válidos são marcados como verificados (e, portanto, publicados).
 */
final class ContribuicoesTest extends TestCase
{
    /** @var array<string, mixed> */
    private array $contribuicoes;

    protected function setUp(): void
    {
        $dados = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/docs/dados-institucionais.json'), true, 512, JSON_THROW_ON_ERROR);
        $this->contribuicoes = $dados['contribuicoes'] ?? [];
    }

    private static function ibanValido(string $iban): bool
    {
        $iban = strtoupper(str_replace(' ', '', $iban));
        if (preg_match('/^AO\d{23}$/', $iban) !== 1) {
            return false;
        }

        $rearranjado = substr($iban, 4) . substr($iban, 0, 4);
        $numerico = preg_replace_callback('/[A-Z]/', static fn (array $m): string => (string) (ord($m[0]) - 55), $rearranjado);

        $resto = 0;
        foreach (str_split((string) $numerico) as $digito) {
            $resto = ($resto * 10 + (int) $digito) % 97;
        }

        return $resto === 1;
    }

    public function testValidadorDeIbanReconheceCasosConhecidos(): void
    {
        self::assertTrue(self::ibanValido('AO06 0005 0000 6972 1564 1019 7'));
        self::assertFalse(self::ibanValido('AO06 0005 0000 5089 2220 2101 4'));
        self::assertFalse(self::ibanValido('AO06 0005'));
    }

    public function testContasVerificadasTemIbanEContaCoerentes(): void
    {
        self::assertNotSame('', (string) ($this->contribuicoes['titular'] ?? ''));

        $verificadas = 0;
        foreach ($this->contribuicoes['canais'] ?? [] as $canal) {
            if (($canal['verificado'] ?? false) !== true) {
                self::assertNotEmpty($canal['pendencia'] ?? '', "{$canal['nome']} não verificado deve explicar a pendência.");
                continue;
            }
            $verificadas++;

            if ($canal['tipo'] === 'transferencia') {
                self::assertTrue(self::ibanValido((string) $canal['iban']), "IBAN inválido em {$canal['nome']}.");

                $digitosConta = preg_replace('/\D+/', '', (string) $canal['conta']);
                $bbanDoIban = substr(str_replace(' ', '', (string) $canal['iban']), 4);
                self::assertSame($bbanDoIban, $digitosConta, "Número da conta de {$canal['nome']} não corresponde ao IBAN.");
                self::assertMatchesRegularExpression('/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/', (string) $canal['swift']);
            }
        }

        self::assertGreaterThan(0, $verificadas, 'Deve existir pelo menos um canal verificado.');
    }
}
