<?php
/**
 * Cabeçalho compartilhado.
 * Antes de incluir, a página pode definir:
 *   $titulo    (string)  título da aba
 *   $cssPagina (array)   ex.: ['home']  -> css/pages/home.css
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/auth.php';

$logado    = usuario_id() !== null;
$titulo    = $titulo ?? NOME_SITE;
$cssPagina = $cssPagina ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?></title>
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/global.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/components/header.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/components/footer.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/components/buttons.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/components/forms.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/components/cards.css">
<?php foreach ($cssPagina as $css): ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/pages/<?= e($css) ?>.css">
<?php endforeach; ?>
</head>
<body>
<header class="header">
  <div class="header__inner">

    <a href="<?= BASE_URL ?>/index.php" class="logo" aria-label="Página inicial">
      <img src="<?= BASE_URL ?>/img/logo.png" alt="CrekVert" class="logo__img"
           onerror="this.style.display='none'; this.nextElementSibling.hidden=false">
      <span class="logo__texto" hidden>CREKVERT</span>
    </a>

    <button type="button"
            class="menu-toggle"
            id="menu-toggle"
            aria-label="Abrir menu"
            aria-controls="header-menu"
            aria-expanded="false">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <div class="header__menu" id="header-menu">

      <nav aria-label="Navegação principal">
        <ul class="nav">
          <li>
            <a href="<?= BASE_URL ?>/index.php?ver=todas#ferramentas"
               class="nav__link" data-nav-ferramentas>
              Ferramentas
            </a>
          </li>

          <li>
            <a href="<?= BASE_URL ?>/index.php#sobre" class="nav__link">
              Saiba mais
            </a>
          </li>
        </ul>
      </nav>

      <div class="header__direita">

        <?php if ($logado): ?>
          <a href="<?= BASE_URL ?>/historico.php" class="nav__pill">
            Histórico
          </a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/login.php" class="nav__link">
            Fazer login
          </a>
        <?php endif; ?>

        <a href="<?= BASE_URL . ($logado ? '/perfil.php' : '/login.php') ?>"
           class="avatar"
           aria-label="<?= $logado ? 'Minha conta' : 'Fazer login' ?>">

          <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
            <circle cx="12" cy="8" r="4" fill="currentColor"/>
            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z" fill="currentColor"/>
          </svg>

        </a>

      </div>

    </div>
  </div>
</header>

<script>
  (() => {
    const header = document.querySelector('.header');
    const botao = document.getElementById('menu-toggle');
    const menu = document.getElementById('header-menu');

    function alterarMenu(aberto) {
      header.classList.toggle('menu-aberto', aberto);
      botao.setAttribute('aria-expanded', String(aberto));
      botao.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
    }

    botao.addEventListener('click', () => {
      alterarMenu(!header.classList.contains('menu-aberto'));
    });

    menu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => alterarMenu(false));
    });

    document.addEventListener('click', evento => {
      if (!header.contains(evento.target)) {
        alterarMenu(false);
      }
    });

    document.addEventListener('keydown', evento => {
      if (evento.key === 'Escape' && header.classList.contains('menu-aberto')) {
        alterarMenu(false);
        botao.focus();
      }
    });

    window.matchMedia('(max-width: 768px)').addEventListener('change', () => {
      alterarMenu(false);
    });

    header.classList.add('header--js');
  })();
</script>