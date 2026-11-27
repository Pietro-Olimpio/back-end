<?php
declare(strict_types=1);

// A categoria é capturada da query string e encaminhada ao Model.
$categoria = trim((string)($_GET['categoria'] ?? ''));
echo $categoria === ''
    ? 'Catálogo completo.' . PHP_EOL
    : 'Filtro aplicado: ' . htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') . PHP_EOL;
