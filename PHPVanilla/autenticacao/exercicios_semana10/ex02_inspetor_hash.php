<?php
declare(strict_types=1);

$senha = $argv[1] ?? 'Senai@2026';
$hash = password_hash($senha, PASSWORD_ARGON2ID);
$partes = explode('$', $hash);
echo 'Algoritmo: ' . ($partes[1] ?? '') . PHP_EOL;
echo 'Versão: ' . ($partes[2] ?? '') . PHP_EOL;
echo 'Parâmetros: ' . ($partes[3] ?? '') . PHP_EOL;
echo 'Salt e hash codificados: ' . ($partes[4] ?? '') . ' / ' . ($partes[5] ?? '') . PHP_EOL;
