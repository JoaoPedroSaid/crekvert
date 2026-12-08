<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/Historico.php';
require_once __DIR__ . '/../src/catalogo.php';

$usuario = exigir_usuario();
$pagina = filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]) ?: 1;
$erro = '';
$registros = [];
$sucesso = $_SESSION['historico_msg'] ?? '';
unset($_SESSION['historico_msg']);
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_valido(post('csrf'))) {
            http_response_code(403);
            $erro = 'Sessão expirada. Tente novamente.';
        } else {
            $id = filter_var(post('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$id || !Historico::excluir((int)$usuario['id'], $id)) {
                $erro = 'Registro não encontrado.';
                http_response_code(404);
            } else {
                $_SESSION['historico_msg'] = 'Conversão removida.';
                redirecionar('historico.php');
            }
        }
    }
    $registros = Historico::listar((int)$usuario['id'], $pagina);
} catch (Throwable $ex) {
    error_log('CrekVert: falha no histórico.');
    $erro = 'Não foi possível consultar o histórico. Tente novamente.';
}

$temMais = count($registros) > 20;
$registros = array_slice($registros, 0, 20);
function unidade_historico(string $categoria, string $unidade): string {
    $cat = obter_categoria($categoria);
    return $cat['unidades'][$unidade]['simbolo'] ?? $unidade;
}
function numero_historico(float $valor): string {
    return str_replace('.', ',', sprintf('%.12g', $valor));
}

$titulo = 'Histórico | CrekVert';
$cssPagina = ['conta'];
require __DIR__ . '/../includes/header.php';
?>
<main class="conta container">
  <header class="conta__topo">
    <div>
      <p class="texto-suave">Minhas ferramentas</p>
      <h1>Histórico de conversões</h1>
      <p class="texto-suave">Consulte as conversões que você salvou.</p>
    </div>
    <a class="btn btn--principal" href="<?= BASE_URL ?>/index.php?ver=todas#ferramentas">Nova conversão</a>
  </header>
  <?php if ($erro !== ''): ?><p class="conta__aviso form-msg--erro" role="alert"><?= e($erro) ?></p><?php endif; ?>
  <?php if ($sucesso !== ''): ?><p class="conta__aviso form-msg--ok" role="status"><?= e($sucesso) ?></p><?php endif; ?>
  <?php if (!$registros): ?>
    <section class="conta__card conta__vazio">
      <h2><?= $pagina > 1 ? 'Nenhum registro nesta página' : 'Nenhuma conversão salva' ?></h2>
      <p class="texto-suave">Use o botão “Salvar conversão” nas ferramentas para preencher seu histórico.</p>
      <?php if ($pagina > 1): ?><a class="btn-pill" href="<?= BASE_URL ?>/historico.php">Voltar ao início</a><?php endif; ?>
    </section>
  <?php else: ?>
    <ul class="historico__lista">
      <?php foreach ($registros as $r): ?>
        <li class="historico__item">
          <div>
            <a class="historico__categoria" href="<?= BASE_URL ?>/conversor.php?tipo=<?= e($r['categoria_slug']) ?>"><?= e($r['categoria_nome']) ?></a>
            <p class="historico__valor"><?= e(numero_historico((float)$r['valor'])) ?> <?= e(unidade_historico($r['categoria_slug'], $r['unidade_origem'])) ?> <span aria-label="equivale a">→</span> <?= e(numero_historico((float)$r['resultado'])) ?> <?= e(unidade_historico($r['categoria_slug'], $r['unidade_destino'])) ?></p>
            <time class="texto-suave" datetime="<?= e(str_replace(' ', 'T', $r['criado_em'])) ?>"><?= e(date('d/m/Y H:i', strtotime($r['criado_em']))) ?></time>
          </div>
          <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string)$r['id']) ?>">
            <button type="submit" class="btn-pill" aria-label="Remover conversão de <?= e($r['categoria_nome']) ?>">Remover</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
    <nav class="conta__acoes historico__paginacao" aria-label="Páginas do histórico">
      <?php if ($pagina > 1): ?><a class="btn-pill" href="?pagina=<?= $pagina - 1 ?>">Anterior</a><?php endif; ?>
      <span class="texto-suave">Página <?= $pagina ?></span>
      <?php if ($temMais): ?><a class="btn-pill" href="?pagina=<?= $pagina + 1 ?>">Próxima</a><?php endif; ?>
    </nav>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
