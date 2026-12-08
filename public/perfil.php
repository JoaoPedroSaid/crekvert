<?php
require_once __DIR__ . '/../src/auth.php';
$usuario = exigir_usuario();
$username = $usuario['username'];
$email = $usuario['email'];
$erro = '';
$sucesso = $_SESSION['perfil_msg'] ?? '';
unset($_SESSION['perfil_msg']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = post('acao');
    if (!csrf_valido(post('csrf'))) {
        http_response_code(403);
        $erro = 'Sessão expirada. Tente novamente.';
    } elseif (!senha_confere(post('senha_atual'), $usuario['senha_hash'])) {
        $erro = 'Senha atual incorreta.';
    } elseif ($acao === 'excluir') {
        if (post('confirmar_exclusao') !== 'sim') {
            $erro = 'Confirme a exclusão da conta.';
        } else {
            try {
                $stmt = db()->prepare('DELETE FROM usuarios WHERE id = ? AND senha_hash = ?');
                $stmt->execute([$usuario['id'], $usuario['senha_hash']]);
                if ($stmt->rowCount() !== 1) throw new RuntimeException('Conta modificada em outra sessão.');
                sair();
                redirecionar('index.php');
            } catch (Throwable $ex) {
                $erro = erro_conta($ex);
            }
        }
    } elseif ($acao === 'editar') {
        $username = trim(post('username'));
        $email = strtolower(trim(post('email')));
        $senha = post('senha');
        $confirmar = post('confirmar');
        $erro = validar_dados($username, $email) ?? '';
        if ($erro === '' && ($senha !== '' || $confirmar !== '')) {
            $erro = validar_senha($senha, $confirmar) ?? '';
        }
        if ($erro === '') {
            try {
                $hash = $senha !== '' ? password_hash($senha, PASSWORD_DEFAULT) : $usuario['senha_hash'];
                $stmt = db()->prepare('UPDATE usuarios SET username = ?, email = ?, senha_hash = ? WHERE id = ? AND senha_hash = ?');
                $stmt->execute([$username, $email, $hash, $usuario['id'], $usuario['senha_hash']]);
                if ($stmt->rowCount() === 0) {
                    $atual = buscar_usuario((int) $usuario['id']);
                    if (!$atual || $atual['senha_hash'] !== $usuario['senha_hash']) {
                        throw new RuntimeException('A conta foi modificada em outra sessão.');
                    }
                }
                if ($senha !== '') {
                    entrar((int) $usuario['id']);
                }
                $_SESSION['perfil_msg'] = 'Dados atualizados com sucesso.';
                redirecionar('perfil.php');
            } catch (Throwable $ex) {
                $erro = erro_conta($ex);
            }
        }
    } else {
        http_response_code(422);
        $erro = 'Operação inválida.';
    }
}

$titulo = 'Meu perfil | CrekVert';
$cssPagina = ['conta'];
$jsPagina = ['validacao'];
require __DIR__ . '/../includes/header.php';
?>
<main class="conta container">
  <header class="conta__topo">
    <div>
      <p class="texto-suave">Minha conta</p>
      <h1>Olá, <?= e($usuario['username']) ?>!</h1>
      <p class="texto-suave">Gerencie seus dados e acompanhe suas conversões.</p>
    </div>
    <div class="conta__acoes">
      <a class="btn btn--principal" href="<?= BASE_URL ?>/historico.php">Meu histórico</a>
      <form method="post" action="<?= BASE_URL ?>/logout.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button class="btn-pill" type="submit">Sair</button>
      </form>
    </div>
  </header>

  <?php if ($erro !== ''): ?><p class="conta__aviso form-msg--erro" role="alert"><?= e($erro) ?></p><?php endif; ?>
  <?php if ($sucesso !== ''): ?><p class="conta__aviso form-msg--ok" role="status"><?= e($sucesso) ?></p><?php endif; ?>

  <section class="conta__card">
    <h2>Dados cadastrais</h2>
    <p class="texto-suave">Digite sua senha atual para confirmar alterações. Deixe a nova senha em branco se não quiser modificá-la.</p>
    <form method="post" data-validar novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="acao" value="editar">
      <div class="conta__campos">
        <div class="campo">
          <label for="username">Nome de usuário</label>
          <input class="campo__input" name="username" id="username" value="<?= e($username) ?>" required minlength="3" maxlength="30" autocomplete="username">
          <small class="campo__erro"></small>
        </div>
        <div class="campo">
          <label for="email">E-mail</label>
          <input class="campo__input" type="email" name="email" id="email" value="<?= e($email) ?>" required maxlength="120" autocomplete="email">
          <small class="campo__erro"></small>
        </div>
        <div class="campo">
          <label for="senha">Nova senha (opcional)</label>
          <input class="campo__input" type="password" name="senha" id="senha" minlength="8" maxlength="72" autocomplete="new-password">
          <small class="campo__erro"></small>
        </div>
        <div class="campo">
          <label for="confirmar">Confirmar nova senha</label>
          <input class="campo__input" type="password" name="confirmar" id="confirmar" maxlength="72" autocomplete="new-password" data-igual="#senha">
          <small class="campo__erro"></small>
        </div>
        <div class="campo conta__campo-largo">
          <label for="senha-atual">Senha atual</label>
          <input class="campo__input" type="password" name="senha_atual" id="senha-atual" required maxlength="72" autocomplete="current-password">
          <small class="campo__erro"></small>
        </div>
      </div>
      <button class="btn btn--principal" type="submit">Salvar alterações</button>
    </form>
  </section>

  <section class="conta__card conta__card--perigo">
    <h2>Excluir minha conta</h2>
    <p class="texto-suave">Sua conta e todas as conversões salvas serão removidas definitivamente.</p>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="acao" value="excluir">
      <div class="campo">
        <label for="senha-exclusao">Senha atual</label>
        <input class="campo__input" type="password" id="senha-exclusao" name="senha_atual" required maxlength="72" autocomplete="current-password">
      </div>
      <label class="conta__confirmar"><input type="checkbox" name="confirmar_exclusao" value="sim" required> Confirmo a exclusão definitiva.</label>
      <button class="btn conta__btn-perigo" type="submit">Excluir conta</button>
    </form>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
