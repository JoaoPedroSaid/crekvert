<footer class="footer">
  <div class="footer__inner">
    <p class="footer__copy">© CrekVert 2025 ®</p>
    <nav aria-label="Rodapé">
      <ul class="footer__links">
        <li><a href="<?= BASE_URL ?>/index.php#sobre">Saiba mais</a></li>
        <li><a href="<?= BASE_URL ?>/historico.php" class="footer__link--suave">Histórico</a></li>
      </ul>
    </nav>
  </div>
</footer>
<?php foreach (($jsPagina ?? []) as $js): ?>
<script src="<?= BASE_URL ?>/js/<?= e($js) ?>.js" defer></script>
<?php endforeach; ?>
</body>
</html>
