<?php

declare(strict_types=1);

namespace Imne\Website\Tests\Unit;

use Imne\Website\Support\WhatsApp;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class WhatsAppTest extends TestCase
{
    public function testNormalisesFormattedAngolanNumber(): void
    {
        self::assertSame('https://wa.me/244930561688', WhatsApp::link('+244 930 561 688'));
    }

    public function testEmptyMessageProducesPlainLink(): void
    {
        self::assertSame('https://wa.me/244930561688', WhatsApp::link('244930561688', '   '));
    }

    public function testEncodesAccentsSpacesAndLineBreaks(): void
    {
        self::assertSame(
            'https://wa.me/244930561688?text=Ol%C3%A1%21%0APedido%20de%20ora%C3%A7%C3%A3o%20%26%20visita',
            WhatsApp::link('+244 930 561 688', "Olá!\nPedido de oração & visita"),
        );
    }

    public function testRejectsInvalidNumber(): void
    {
        $this->expectException(InvalidArgumentException::class);
        WhatsApp::link('abc 12');
    }
}
