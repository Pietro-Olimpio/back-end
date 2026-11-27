<?php
declare(strict_types=1);

// Demonstra a resposta JSON usada pelo endpoint RESTful.
$produtos = [['id' => 1, 'nome' => 'Fresa', 'categoria' => 'Usinagem']];
header('Content-Type: application/json; charset=utf-8');
http_response_code(200);
echo json_encode(['produtos' => $produtos], JSON_UNESCAPED_UNICODE);
