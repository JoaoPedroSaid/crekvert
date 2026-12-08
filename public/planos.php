<?php
// Compatibilidade com links antigos. O CrekVert não oferece mais planos.
require_once __DIR__ . '/../config/app.php';
header('Location: ' . BASE_URL . '/index.php', true, 302);
exit;
