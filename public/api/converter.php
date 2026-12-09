<?php
declare(strict_types=1);

ini_set('display_errors', '0');
require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../src/entrada_conversao.php';

header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    json_resposta(['erro' => 'Método não permitido.'], 405);
}
try {
    $conversao = processar_conversao($_GET);
    json_resposta(['resultado' => $conversao['resultado'], 'cotacao' => Cotacoes::info()]);
} catch (InvalidArgumentException $ex) {
    json_resposta(['erro' => $ex->getMessage()], 422);
} catch (CotacaoIndisponivel $ex) {
    error_log('CrekVert: ' . $ex->getMessage());
    json_resposta(['erro' => 'Cotação indisponível no momento. Tente novamente em instantes.'], 503);
} catch (Throwable $ex) {
    error_log('CrekVert: falha interna na conversão: ' . get_class($ex));
    json_resposta(['erro' => 'Não foi possível converter agora. Tente novamente.'], 500);
}
