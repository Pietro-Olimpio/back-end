<?php
declare(strict_types=1);

// DDL e painel usam a mesma conexão PDO configurada no projeto.
$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS auditoria_logins (
    id SERIAL PRIMARY KEY, email VARCHAR(120) NOT NULL, ip VARCHAR(45) NOT NULL,
    user_agent TEXT NOT NULL, sucesso BOOLEAN NOT NULL, data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
SQL;

echo $sql . ';' . PHP_EOL;
echo 'Campos de auditoria: email, IP, User-Agent, sucesso e data_hora.' . PHP_EOL;

function registrarTentativa(PDO $pdo, string $email, bool $sucesso): void
{
    $comando = $pdo->prepare(
        'INSERT INTO auditoria_logins (email, ip, user_agent, sucesso)
         VALUES (:email, :ip, :agente, :sucesso)'
    );
    $comando->execute([
        ':email' => $email,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ':agente' => $_SERVER['HTTP_USER_AGENT'] ?? 'CLI',
        ':sucesso' => $sucesso,
    ]);
}

function listarTentativas(PDO $pdo): array
{
    return $pdo->query(
        'SELECT email, ip, user_agent, sucesso, data_hora
         FROM auditoria_logins ORDER BY data_hora DESC LIMIT 20'
    )->fetchAll(PDO::FETCH_ASSOC);
}

if (getenv('SENAI_PERSISTIR') === '1') {
    require_once __DIR__ . '/../SAAutenticacao/src/ConexaoBanco.php';
    $pdo = ConexaoBanco::obterConexao(__DIR__ . '/../SAAutenticacao/config/database.ini');
    $pdo->exec($sql);
    registrarTentativa($pdo, (string) ($_POST['email'] ?? 'painel@senai.br'), false);
    foreach (listarTentativas($pdo) as $tentativa) {
        echo htmlspecialchars((string) $tentativa['email']) . ' | ';
        echo htmlspecialchars((string) $tentativa['ip']) . PHP_EOL;
    }
}
