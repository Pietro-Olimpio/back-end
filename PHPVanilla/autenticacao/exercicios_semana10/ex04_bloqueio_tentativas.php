<?php
declare(strict_types=1);

session_start();
$agora = time();
$bloqueio = (int) ($_SESSION['bloqueio_login'] ?? 0);
if ($bloqueio > $agora) {
    exit('Login bloqueado por ' . ($bloqueio - $agora) . ' segundos.');
}

$senhaCorreta = hash_equals('Senha@2026', (string) ($_POST['senha'] ?? ''));
if ($senhaCorreta) {
    $_SESSION['tentativas_login'] = 0;
    unset($_SESSION['bloqueio_login']);
    exit('Login autorizado.');
}

$_SESSION['tentativas_login'] = ((int) ($_SESSION['tentativas_login'] ?? 0)) + 1;
if ($_SESSION['tentativas_login'] >= 3) {
    $_SESSION['bloqueio_login'] = $agora + 60;
    $_SESSION['tentativas_login'] = 0;
}
echo 'Credenciais incorretas.';
