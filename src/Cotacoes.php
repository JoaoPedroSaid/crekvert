<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';

class CotacaoIndisponivel extends RuntimeException {}

/** Cache-aside com fallback temporário para a última cotação válida. */
final class Cotacoes
{
    private const URL = 'https://economia.awesomeapi.com.br/json/last/USD-BRL,EUR-BRL,GBP-BRL,JPY-BRL';
    private const MOEDAS = ['USD', 'EUR', 'GBP', 'JPY'];
    private const CACHE = __DIR__ . '/../config/cache/cotacoes.json';
    private const TTL = 300;
    private const MAX_IDADE = 86400;
    private const RETENTATIVA = 60;
    private static ?array $info = null;

    public static function info(): ?array { return self::$info; }
    public static function limparInfo(): void { self::$info = null; }

    private static function lerCache(): ?array
    {
        $cache = json_decode((string) @file_get_contents(self::CACHE), true);
        if (!is_array($cache) || !is_int($cache['obtido_em'] ?? null)
            || $cache['obtido_em'] > time() || !self::validarTaxas($cache['taxas'] ?? null)) {
            return null;
        }
        return $cache;
    }

    private static function retornar(array $cache, bool $desatualizada): array
    {
        self::$info = ['obtido_em' => $cache['obtido_em'], 'desatualizada' => $desatualizada];
        return $cache['taxas'];
    }

    /** Escrita atômica: leitores nunca recebem um JSON parcialmente gravado. */
    private static function gravar(array $cache): void
    {
        $tmp = @tempnam(dirname(self::CACHE), 'cotacao-');
        if ($tmp === false) return;
        $json = json_encode($cache);
        if ($json !== false && @file_put_contents($tmp, $json) === strlen($json)) {
            @chmod($tmp, 0600);
            if (@rename($tmp, self::CACHE)) return;
        }
        @unlink($tmp);
    }

    public static function taxas(): array
    {
        self::limparInfo();
        $cache = self::lerCache();
        if ($cache !== null && time() - $cache['obtido_em'] < self::TTL) {
            return self::retornar($cache, false);
        }
        $dir = dirname(self::CACHE);
        if (!is_dir($dir)) @mkdir($dir, 0700, true);
        // Serializa atualizações concorrentes; releitura após obter o lock.
        $lock = @fopen(self::CACHE . '.lock', 'c');
        $bloqueado = $lock !== false && @flock($lock, LOCK_EX);
        try {
            $cache = self::lerCache() ?? $cache;
            if ($cache !== null && time() - $cache['obtido_em'] < self::TTL) {
                return self::retornar($cache, false);
            }
            if ($cache !== null && time() - $cache['obtido_em'] <= self::MAX_IDADE
                && is_int($cache['falha_em'] ?? null) && $cache['falha_em'] <= time()
                && time() - $cache['falha_em'] < self::RETENTATIVA) {
                return self::retornar($cache, true);
            }
            try {
                $dados = json_decode(self::consultar(), true);
                $taxas = ['BRL' => 1.0];
                foreach (self::MOEDAS as $moeda) {
                    $bid = $dados[$moeda . 'BRL']['bid'] ?? null;
                    if (!is_numeric($bid)) throw new CotacaoIndisponivel('Cotação indisponível.');
                    $taxas[$moeda] = (float) $bid;
                }
                if (!self::validarTaxas($taxas)) throw new CotacaoIndisponivel('Cotação inválida.');
                $novo = ['obtido_em' => time(), 'taxas' => $taxas];
                if ($bloqueado) self::gravar($novo);
                return self::retornar($novo, false);
            } catch (CotacaoIndisponivel $ex) {
                if ($cache === null || time() - $cache['obtido_em'] > self::MAX_IDADE) throw $ex;
                error_log('CrekVert: usando cache de câmbio após falha da API.');
                $cache['falha_em'] = time();
                if ($bloqueado) self::gravar($cache);
                return self::retornar($cache, true);
            }
        } finally {
            if ($lock !== false) {
                if ($bloqueado) flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }

    private static function validarTaxas(mixed $taxas): bool
    {
        if (!is_array($taxas) || !isset($taxas['BRL']) || (float) $taxas['BRL'] !== 1.0) {
            return false;
        }
        foreach (self::MOEDAS as $moeda) {
            $taxa = $taxas[$moeda] ?? null;
            if (!is_numeric($taxa) || !is_finite((float) $taxa) || (float) $taxa <= 0) {
                return false;
            }
        }
        return true;
    }

    private static function consultar(): string
    {
        $headers = ['Accept: application/json'];
        $chave = trim(env('AWESOME_API_KEY', '') ?? '');
        if ($chave !== '') {
            if (preg_match('/[\r\n]/', $chave)) {
                throw new CotacaoIndisponivel('Chave de câmbio inválida.');
            }
            $headers[] = 'x-api-key: ' . $chave;
        }

        if (function_exists('curl_init')) {
            $curl = curl_init(self::URL);
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT => 3,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ]);
            $resposta = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
        } else {
            // Alternativa para instalações PHP sem a extensão cURL.
            $contexto = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => implode("\r\n", $headers),
                    'timeout' => 3,
                    'follow_location' => 0,
                    'ignore_errors' => true,
                ],
                'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
            ]);
            $resposta = @file_get_contents(self::URL, false, $contexto);
            $status = 0;
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $http_response_header[0] ?? '', $partes)) {
                $status = (int) $partes[1];
            }
        }

        if ($status !== 200 || !is_string($resposta) || $resposta === '') {
            throw new CotacaoIndisponivel('Serviço de câmbio indisponível; HTTP ' . $status . '.');
        }
        return $resposta;
    }
}
