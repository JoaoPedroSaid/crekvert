<?php
require_once __DIR__ . '/../config/app.php';
require __DIR__ . '/../src/catalogo.php';

$titulo    = 'CrekVert | Conversão de medidas';
$cssPagina = ['home'];
$jsPagina  = ['home'];
require __DIR__ . '/../includes/header.php';
?>
<main>
  <section class="hero container" id="ferramentas">
    <h1 class="hero__titulo">Todas as ferramentas de conversão de medidas que você precisa!</h1>
    <p class="hero__sub">Basta selecionar uma das opções abaixo e começar a converter!</p>

    <div class="filtros" role="group" aria-label="Filtrar ferramentas por categoria">
      <button type="button" class="filtro ativo" data-filtro="todas">Todas</button>
      <?php foreach (listar_grupos() as $grupo): ?>
        <button type="button" class="filtro" data-filtro="<?= e($grupo) ?>"><?= e($grupo) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="grade-wrapper" id="grade-wrapper">
      <div class="grade" id="grade">
        <?php foreach (catalogo() as $slug => $cat): ?>
          <a class="card-ferramenta" href="<?= BASE_URL ?>/conversor.php?tipo=<?= e($slug) ?>" data-grupo="<?= e($cat['grupo']) ?>">
            <span class="card-ferramenta__nome"><?= e($cat['nome']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <button type="button" class="btn btn--principal btn--grande" id="btn-ver-mais-ferramentas">Ver mais</button>
  </section>

  <section class="sobre container" id="sobre">
    <p class="sobre__texto">
      CrekVert é um projeto individual open source com o intuito de unir diversas ferramentas de conversão de medidas em um único site.
    </p>
    <button type="button" class="btn-pill" id="btn-sobre" aria-expanded="false" aria-controls="sobre-extra">Ver mais</button>

    <div class="expansivel" id="sobre-extra">
      <div class="expansivel__conteudo">
        <p>O CrekVert facilita conversões para os estudos, trabalho e dia a dia, reunindo unidades de medida e moedas em uma interface simples.</p>
        <p>As ferramentas são gratuitas. Ao criar uma conta, você pode salvar conversões e consultá-las novamente no seu histórico.</p>
      </div>
    </div>
  </section>

  <figure class="banner">
    <!-- Troque public/img/home-banner.jpg pela foto da mesa -->
    <img src="<?= BASE_URL ?>/img/home-banner.jpg" alt="Mesa de trabalho com notebook, anotações e luminária"
         onerror="this.style.display='none'">
  </figure>

  <p class="premium container">
    <?php if ($logado): ?>
      Acesse seu <a href="<?= BASE_URL ?>/historico.php" class="premium__link">histórico de conversões</a> a qualquer momento.
    <?php else: ?>
      <a href="<?= BASE_URL ?>/cadastro.php" class="premium__link">Crie uma conta gratuita</a> para salvar suas conversões favoritas.
    <?php endif; ?>
  </p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
