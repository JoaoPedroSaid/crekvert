<?php
require_once __DIR__ . '/../src/auth.php';
if (usuario_id()) redirecionar('perfil.php');

$username = '';
$email = '';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(post('username'));
    $email = strtolower(trim(post('email')));
    $senha = post('senha');
    $confirmar = post('confirmar');
    if (!csrf_valido(post('csrf'))) {
        http_response_code(403);
        $erro = 'Sessão expirada. Tente novamente.';
    } else {
        $erro = validar_dados($username, $email) ?? validar_senha($senha, $confirmar) ?? '';
        if ($erro === '') {
            try {
                $pdo = db();
                $stmt = $pdo->prepare('INSERT INTO usuarios (username, email, senha_hash) VALUES (?, ?, ?)');
                $stmt->execute([$username, $email, password_hash($senha, PASSWORD_DEFAULT)]);
                entrar((int) $pdo->lastInsertId());
                redirecionar('perfil.php');
            } catch (Throwable $ex) {
                $erro = erro_conta($ex);
            }
        }
    }
}
$titulo = 'Criar conta | CrekVert';
$cssPagina = ['auth'];
$jsPagina = ['validacao'];
require __DIR__ . '/../includes/header.php';
?>
<main class="auth">
  <section class="auth__card">
    <div class="auth__boas-vindas">
      <h1>Bem-vindo(a)!</h1>
      <p>Crie sua conta gratuita para salvar suas conversões e consultá-las quando quiser.</p>
    </div>
    <form class="auth__form" id="form-cadastro" method="post" data-validar novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="campo">
        <label class="sr-only" for="username">Nome de usuário</label>
        <input class="campo__input" type="text" id="username" name="username" placeholder="Nome de usuário:"
               value="<?= e($username) ?>" autocomplete="username" required minlength="3" maxlength="30">
        <small class="campo__erro"></small>
      </div>
      <div class="campo">
        <label class="sr-only" for="email">Email</label>
        <input class="campo__input" type="email" id="email" name="email" placeholder="Email:"
               value="<?= e($email) ?>" autocomplete="email" required maxlength="120">
        <small class="campo__erro"></small>
      </div>
      <div class="campo">
        <label class="sr-only" for="senha">Senha</label>
        <input class="campo__input" type="password" id="senha" name="senha" placeholder="Senha:"
               autocomplete="new-password" required minlength="8" maxlength="72">
        <small class="campo__erro"></small>
      </div>
      <div class="campo">
        <label class="sr-only" for="confirmar">Confirmar senha</label>
        <input class="campo__input" type="password" id="confirmar" name="confirmar" placeholder="Confirmar senha:"
               autocomplete="new-password" required maxlength="72" data-igual="#senha">
        <small class="campo__erro"></small>
      </div>
      <?php if ($erro !== ''): ?><p class="form-msg form-msg--erro" role="alert"><?= e($erro) ?></p><?php endif; ?>
      <div class="auth__acoes">
        <button type="submit" class="btn btn--principal">Criar conta</button>
        <span class="texto-suave auth__ou">ou</span>
        <a href="<?= BASE_URL ?>/login.php" class="auth__link">Fazer login em uma conta existente</a>
      </div>
    </form>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
