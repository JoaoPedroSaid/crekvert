<?php
declare(strict_types=1);
ini_set('display_errors', '0');
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/entrada_conversao.php';
require_once __DIR__ . '/../../src/Historico.php';

header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    json_resposta(['erro' => 'Método não permitido.'], 405);
}
$id = usuario_id();
if (!$id) json_resposta(['erro' => 'Faça login para salvar conversões.'], 401);
if (!csrf_valido($_POST['csrf'] ?? null)) json_resposta(['erro' => 'Sessão expirada. Atualize a página.'], 403);
try {
    if (buscar_usuario($id) === null) {
        sair();
        json_resposta(['erro' => 'Faça login novamente.'], 401);
    }
    // Nunca confia em resultado ou usuário enviado pelo cliente.
    $conversao = processar_conversao($_POST);
    Historico::salvar($id, $conversao);
    json_resposta(['resultado' => $conversao['resultado'], 'cotacao' => Cotacoes::info(), 'mensagem' => 'Conversão salva!'], 201);
} catch (InvalidArgumentException $ex) {
    json_resposta(['erro' => $ex->getMessage()], 422);
} catch (CotacaoIndisponivel $ex) {
    json_resposta(['erro' => 'Cotação indisponível. Não foi possível salvar.'], 503);
} catch (Throwable $ex) {
    error_log('CrekVert: falha ao salvar histórico (' . get_class($ex) . ').');
    json_resposta(['erro' => 'Não foi possível salvar a conversão.'], 500);
}
