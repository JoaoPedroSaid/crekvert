<?php
declare(strict_types=1);

ini_set('display_errors', '0');

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

function iniciar_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_URL . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function usuario_id(): ?int
{
    iniciar_sessao();
    return isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : null;
}

function csrf_token(): string
{
    iniciar_sessao();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_valido(mixed $token): bool
{
    iniciar_sessao();
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function post(string $campo): string
{
    return is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
}

function redirecionar(string $pagina): never
{
    header('Location: ' . BASE_URL . '/' . $pagina, true, 303);
    exit;
}

function entrar(int $id): void
{
    iniciar_sessao();
    session_regenerate_id(true);
    $_SESSION = ['usuario_id' => $id, 'csrf' => bin2hex(random_bytes(32))];
}

function sair(): void
{
    iniciar_sessao();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'],
        'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'],
    ]);
    session_destroy();
}

function buscar_usuario(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, username, email, senha_hash, criado_em FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** Para páginas privadas; não confia em uma sessão cujo usuário foi excluído. */
function exigir_usuario(): array
{
    $id = usuario_id();
    if (!$id) redirecionar('login.php');
    try {
        $u = buscar_usuario($id);
    } catch (Throwable $ex) {
        error_log('CrekVert: falha ao consultar usuário.');
        http_response_code(503);
        exit('Serviço temporariamente indisponível. Tente novamente.');
    }
    if ($u === null) {
        sair();
        redirecionar('login.php');
    }
    return $u;
}

function validar_dados(string $username, string $email): ?string
{
    if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $username)) {
        return 'Use de 3 a 30 letras, números, pontos, traços ou underscores no nome de usuário.';
    }
    if (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Informe um e-mail válido.';
    }
    return null;
}

function validar_senha(string $senha, string $confirmar): ?string
{
    if (strlen($senha) > 72 || str_contains($senha, "\0") || !preg_match('/^.{8,72}\z/us', $senha)) {
        return 'Use uma senha de pelo menos 8 caracteres e até 72 bytes.';
    }
    return $senha === $confirmar ? null : 'As senhas não coincidem.';
}

function senha_confere(string $senha, string $hash): bool
{
    return strlen($senha) <= 72 && !str_contains($senha, "\0") && password_verify($senha, $hash);
}

function erro_conta(Throwable $ex): string
{
    if ($ex instanceof PDOException && $ex->getCode() === '23000') {
        return 'Nome de usuário ou e-mail já utilizado.';
    }
    error_log('CrekVert: falha em operação de conta (' . get_class($ex) . ').');
    return 'Não foi possível concluir a operação. Tente novamente.';
}
