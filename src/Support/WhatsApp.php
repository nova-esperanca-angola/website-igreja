<?php

declare(strict_types=1);

namespace Imne\Website\Support;

use InvalidArgumentException;

/**
 * Gera ligações "clique para conversar" do WhatsApp (https://wa.me/).
 *
 * O site não tem formulário: os pedidos de oração, visita e informações seguem
 * pelo WhatsApp da igreja, já com o texto escrito. Nada é guardado no servidor.
 */
final class WhatsApp
{
    public static function link(string $telefone, ?string $mensagem = null): string
    {
        $digitos = preg_replace('/\D+/', '', $telefone) ?? '';
        if (strlen($digitos) < 8 || strlen($digitos) > 15) {
            throw new InvalidArgumentException('Número de WhatsApp inválido: ' . $telefone);
        }

        $url = 'https://wa.me/' . $digitos;
        $mensagem = trim((string) $mensagem);

        return $mensagem === '' ? $url : $url . '?text=' . rawurlencode($mensagem);
    }
}
