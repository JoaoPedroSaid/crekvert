<?php
declare(strict_types=1);

require_once __DIR__ . '/Conversor.php';

/** Valida e processa dados vindos de GET ou POST. */
function processar_conversao(array $entrada): array
{
    $categoria = $entrada['categoria'] ?? '';
    $de = $entrada['de'] ?? '';
    $para = $entrada['para'] ?? '';
    $texto = $entrada['valor'] ?? '';
    if (!is_string($categoria) || !is_string($de) || !is_string($para) || !is_string($texto)) {
        throw new InvalidArgumentException('Parâmetros inválidos.');
    }
    $valor = filter_var(str_replace(',', '.', trim($texto)), FILTER_VALIDATE_FLOAT);
    if ($valor === false || !is_finite($valor) || abs($valor) > 1e15) {
        throw new InvalidArgumentException('Digite um número válido.');
    }
    $resultado = Conversor::converter($categoria, $de, $para, (float) $valor);
    if (!is_finite($resultado)) {
        throw new InvalidArgumentException('Resultado fora do intervalo permitido.');
    }
    return ['categoria' => $categoria, 'de' => $de, 'para' => $para, 'valor' => (float)$valor, 'resultado' => $resultado];
}
