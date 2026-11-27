<?php
declare(strict_types=1);

// CLI seguro: a persistência deve ser delegada ao UsuarioDAO do projeto.
$nome = $argv[1] ?? 'Colaborador SENAI';
$email = $argv[2] ?? 'colaborador@senai.br';
$senha = $argv[3] ?? '';
$complexa = preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/', $senha);
if ($complexa !== 1) {
    fwrite(STDERR, "A senha precisa ter 8 caracteres, maiúscula, minúscula, número e símbolo." . PHP_EOL);
    exit(1);
}
$hash = password_hash($senha, PASSWORD_ARGON2ID);
if (getenv('SENAI_PERSISTIR') === '1') {
    require_once __DIR__ . '/../SAAutenticacao/src/ConexaoBanco.php';
    require_once __DIR__ . '/../SAAutenticacao/src/UsuarioDAO.php';
    $pdo = ConexaoBanco::obterConexao(__DIR__ . '/../SAAutenticacao/config/database.ini');
    (new UsuarioDAO($pdo))->Cadastrar($nome, $email, $senha);
    echo 'Colaborador persistido com segurança.' . PHP_EOL;
    exit;
}
echo $hash . PHP_EOL;
