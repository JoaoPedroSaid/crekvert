<?php
require_once __DIR__ . '/../config/app.php';
require __DIR__ . '/../src/catalogo.php';
require_once __DIR__ . '/../src/helpers.php';

$slug = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : '';
$cat  = obter_categoria($slug);
if ($cat === null) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$unidades = $cat['unidades'];
$chaves   = array_keys($unidades);

$titulo    = 'Conversor de ' . $cat['nome'] . ' | CrekVert';
$cssPagina = ['conversor'];
$jsPagina  = ['conversor'];
require __DIR__ . '/../includes/header.php';

function opcoes(array $unidades, string $selecionada): void
{
    foreach ($unidades as $chave => $un) {
        $sel = $chave === $selecionada ? ' selected' : '';
        echo '<option value="' . e((string) $chave) . '"' . $sel . '>' . e($un['nome']) . ' (' . e($un['simbolo']) . ')</option>';
    }
}
?>
<main class="conversor container">
  <a href="<?= BASE_URL ?>/index.php?ver=todas#ferramentas" class="voltar">&larr; Todas as ferramentas</a>

  <header class="conversor__topo">
    <span class="conversor__grupo"><?= e($cat['grupo']) ?></span>
    <h1>Conversor de <?= e($cat['nome']) ?></h1>
    <p class="texto-suave"><?= e($cat['descricao']) ?></p>
  </header>

  <section class="painel" data-categoria="<?= e($slug) ?>" data-api-url="<?= BASE_URL ?>/api/converter.php" aria-label="Conversor">
    <div class="painel__linha">
      <label class="painel__rotulo" for="valor">Converter de</label>
      <input class="painel__campo" id="valor" type="text" inputmode="decimal" value="1" autocomplete="off">
      <select class="painel__campo painel__select" id="de" aria-label="Unidade de origem">
        <?php opcoes($unidades, $chaves[0]); ?>
      </select>
    </div>

    <button type="button" class="painel__trocar" id="trocar" aria-label="Inverter unidades">&#8645;</button>

    <div class="painel__linha">
      <span class="painel__rotulo" id="rotulo-resultado">Para</span>
      <output class="painel__campo painel__resultado" id="resultado" for="valor de para" aria-labelledby="rotulo-resultado">&mdash;</output>
      <select class="painel__campo painel__select" id="para" aria-label="Unidade de destino">
        <?php opcoes($unidades, $chaves[1] ?? $chaves[0]); ?>
      </select>
    </div>

    <p class="painel__erro" id="erro" role="alert" hidden></p>
    <?php if ($cat['tipo'] === 'moeda'): ?>
      <p class="painel__nota" id="cotacao-status" role="status" hidden></p>
      <p class="painel__nota">Cotação de referência da AwesomeAPI (compra), com cache de 5 minutos. Em caso de falha, pode ser usada uma consulta anterior de até 24 horas. Não inclui taxas de câmbio.</p>
    <?php endif; ?>
    <div class="painel__salvar">
      <?php if ($logado): ?>
        <button class="btn btn--principal" type="button" id="salvar-conversao" data-api="<?= BASE_URL ?>/api/historico.php" data-csrf="<?= e(csrf_token()) ?>" disabled>Salvar conversão</button>
        <a class="btn-pill" href="<?= BASE_URL ?>/historico.php">Ver histórico</a>
        <p id="salvar-msg" class="painel__nota" role="status"></p>
      <?php else: ?>
        <p class="painel__nota"><a class="painel__link" href="<?= BASE_URL ?>/login.php">Faça login</a> para salvar esta conversão.</p>
      <?php endif; ?>
    </div>
  </section>

  <section class="outras" aria-labelledby="titulo-outras">
    <h2 id="titulo-outras">Outras conversões</h2>
    <ul class="outras__lista">
      <?php foreach (catalogo() as $outroSlug => $outra): if ($outroSlug === $slug) continue; ?>
        <li><a class="filtro" href="<?= BASE_URL ?>/conversor.php?tipo=<?= e($outroSlug) ?>"><?= e($outra['nome']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
