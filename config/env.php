<?php
declare(strict_types=1);

/** Lê configurações locais. Variáveis de ambiente têm prioridade sobre o .env. */
function env(string $chave, ?string $padrao = null): ?string
{
    static $config = null;
    if ($config === null) {
        $arquivo = __DIR__ . '/.env';
        $config = is_file($arquivo) ? @parse_ini_file($arquivo, false, INI_SCANNER_RAW) : [];
        if (!is_array($config)) {
            error_log('CrekVert: arquivo .env inválido.');
            $config = [];
        }
    }
    $valor = getenv($chave);
    if ($valor !== false) {
        return $valor;
    }
    return isset($config[$chave]) && is_string($config[$chave]) ? $config[$chave] : $padrao;
}
