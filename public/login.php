<?php
require_once __DIR__ . '/../src/auth.php';
if (usuario_id()) redirecionar('perfil.php');
$email = '';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(post('email')));
    $senha = post('senha');
    if (!csrf_valido(post('csrf'))) {
        http_response_code(403);
        $erro = 'Sessão expirada. Tente novamente.';
    } elseif (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        $erro = 'Informe seu e-mail e sua senha.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, senha_hash FROM usuarios WHERE email = ?');
            $stmt->execute([$email]);
            $u = $stmt->fetch();
            // Verifica um hash fictício quando o usuário não existe.
            $hash = $u['senha_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            $confere = senha_confere($senha, $hash);
            if ($u && $confere) {
                entrar((int) $u['id']);
                redirecionar('perfil.php');
            }
            $erro = 'E-mail ou senha incorretos.';
        } catch (Throwable $ex) {
            $erro = erro_conta($ex);
        }
    }
}
$titulo = 'Entrar | CrekVert';
$cssPagina = ['auth'];
$jsPagina = ['validacao'];
require __DIR__ . '/../includes/header.php';
?>
<main class="auth">
  <section class="auth__card">
    <div class="auth__boas-vindas">
      <h1>Olá de novo!</h1>
      <p>Entre na sua conta para acessar seu histórico de conversões.</p>
    </div>
    <form class="auth__form" id="form-login" method="post" data-validar novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="campo">
        <label class="sr-only" for="email">Email</label>
        <input class="campo__input" type="email" id="email" name="email" placeholder="Email:"
               value="<?= e($email) ?>" autocomplete="email" required maxlength="120">
        <small class="campo__erro"></small>
      </div>
      <div class="campo">
        <label class="sr-only" for="senha">Senha</label>
        <input class="campo__input" type="password" id="senha" name="senha" placeholder="Senha:"
               autocomplete="current-password" required maxlength="72">
        <small class="campo__erro"></small>
      </div>
      <?php if ($erro !== ''): ?><p class="form-msg form-msg--erro" role="alert"><?= e($erro) ?></p><?php endif; ?>
      <div class="auth__acoes">
        <button type="submit" class="btn btn--principal">Entrar</button>
        <span class="texto-suave auth__ou">ou</span>
        <a href="<?= BASE_URL ?>/cadastro.php" class="auth__link">Criar uma nova conta</a>
      </div>
    </form>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
