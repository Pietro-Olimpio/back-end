<?php
declare(strict_types=1);

// Simula o parâmetro numérico aceito pela rota de detalhes.
$id = (int)($argv[1] ?? 0);
if ($id <= 0) {
    http_response_code(404);
    exit('Produto não encontrado.' . PHP_EOL);
}
echo "GET /produtos/{$id} encaminhado para ProdutoController::detalhar()" . PHP_EOL;
