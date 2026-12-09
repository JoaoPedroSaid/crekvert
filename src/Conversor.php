<?php
declare(strict_types=1);

require_once __DIR__ . '/catalogo.php';
require_once __DIR__ . '/Cotacoes.php';

/** Regras de negócio das conversões. */
class Conversor
{
    public static function converter(string $slug, string $de, string $para, float $valor): float
    {
        Cotacoes::limparInfo();
        $cat = obter_categoria($slug);
        if ($cat === null || !isset($cat['unidades'][$de], $cat['unidades'][$para])) {
            throw new InvalidArgumentException('Conversão ou unidade inválida.');
        }

        return match ($cat['tipo']) {
            'temperatura' => self::temperatura($de, $para, $valor),
            'moeda'       => self::moeda($de, $para, $valor),
            default       => $valor * $cat['unidades'][$de]['fator'] / $cat['unidades'][$para]['fator'],
        };
    }

    private static function temperatura(string $de, string $para, float $v): float
    {
        // Regra de negócio: abaixo do zero absoluto não existe.
        $celsius = match ($de) { 'c' => $v, 'f' => ($v - 32) * 5 / 9, 'k' => $v - 273.15 };
        if ($celsius < -273.15) {
            throw new InvalidArgumentException('Valor abaixo do zero absoluto.');
        }
        return match ($para) { 'c' => $celsius, 'f' => $celsius * 9 / 5 + 32, 'k' => $celsius + 273.15 };
    }

    /** Usa a AwesomeAPI (API externa de câmbio). Converte passando pelo real (BRL). */
    private static function moeda(string $de, string $para, float $v): float
    {
        if ($de === $para) {
            return $v;
        }
        $taxas = Cotacoes::taxas();
        return $v * $taxas[$de] / $taxas[$para];
    }
}
