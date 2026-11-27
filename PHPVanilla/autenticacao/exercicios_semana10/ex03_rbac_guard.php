<?php
declare(strict_types=1);

function verificarPermissao(string $perfilMinimo): void
{
    $hierarquia = ['OPERADOR' => 1, 'GESTOR' => 2, 'ADMIN' => 3];
    $atual = strtoupper((string) ($_SESSION['perfil'] ?? ''));
    if (($hierarquia[$atual] ?? 0) < ($hierarquia[strtoupper($perfilMinimo)] ?? 99)) {
        http_response_code(403);
        exit('403 - Permissão negada.');
    }
}

session_start();
verificarPermissao('ADMIN');
echo 'Área administrativa autorizada.';
