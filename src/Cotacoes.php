<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';

class CotacaoIndisponivel extends RuntimeException {}

/** Consulta cotações de referência em BRL e mantém cache por 60 segundos. */
final class Cotacoes
{
    private const URL = 'https://economia.awesomeapi.com.br/json/last/USD-BRL,EUR-BRL,GBP-BRL,JPY-BRL';
    private const MOEDAS = ['USD', 'EUR', 'GBP', 'JPY'];
    private const CACHE = __DIR__ . '/../config/cache/cotacoes.json';
    private const TTL = 60;

    /** @return array<string, float> */
    public static function taxas(): array
    {
        $cache = is_file(self::CACHE) ? json_decode((string) @file_get_contents(self::CACHE), true) : null;
        if (is_array($cache) && is_int($cache['obtido_em'] ?? null)) {
            $idade = time() - $cache['obtido_em'];
            if ($idade >= 0 && $idade < self::TTL) {
                $taxas = $cache['taxas'] ?? null;
                if (self::validarTaxas($taxas)) {
                    return $taxas;
                }
            }
        }

        $dados = json_decode(self::consultar(), true);
        if (!is_array($dados)) {
            throw new CotacaoIndisponivel('Resposta de câmbio inválida.');
        }

        $taxas = ['BRL' => 1.0];
        foreach (self::MOEDAS as $moeda) {
            $bid = $dados[$moeda . 'BRL']['bid'] ?? null;
            if (!is_numeric($bid)) {
                throw new CotacaoIndisponivel('Cotação indisponível.');
            }
            $taxas[$moeda] = (float) $bid;
        }
        if (!self::validarTaxas($taxas)) {
            throw new CotacaoIndisponivel('Cotação inválida.');
        }

        // Se o cache não puder ser escrito, a cotação ainda funciona.
        $dir = dirname(self::CACHE);
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        @file_put_contents(
            self::CACHE,
            json_encode(['obtido_em' => time(), 'taxas' => $taxas]),
            LOCK_EX
        );
        return $taxas;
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
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 10,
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
                    'timeout' => 10,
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
