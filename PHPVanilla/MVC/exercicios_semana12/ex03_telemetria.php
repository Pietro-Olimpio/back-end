<?php
declare(strict_types=1);

// Simulação dos dados que o Request do Laravel entrega ao controller.
$telemetria = [
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'CLI',
];

header('Content-Type: application/json; charset=utf-8');
echo json_encode($telemetria, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
