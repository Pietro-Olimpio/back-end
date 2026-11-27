<?php
declare(strict_types=1);

// Registra o acesso antes de executar a ação da rota.
$diretorio = __DIR__ . '/../SA-senai-suply-mvc/logs';
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0755, true);
}
$linha = sprintf(
    "[%s] [IP: %s] %s %s%s",
    date('Y-m-d H:i:s'),
    $_SERVER['REMOTE_ADDR'] ?? 'CLI',
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_EOL
);
file_put_contents($diretorio . '/acessos.log', $linha, FILE_APPEND | LOCK_EX);
echo 'Acesso registrado.' . PHP_EOL;
