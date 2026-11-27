<?php
declare(strict_types=1);

require_once __DIR__ . '/../SAPOO/src/Exceptions/ContaException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/ValorInvalidoException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/SaldoInsuficienteException.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/Titular.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/ContaBancaria.php';

final class Transacao
{
    public function __construct(
        public readonly string $tipo,
        public readonly float $valor,
        public readonly DateTimeImmutable $dataHora,
        public readonly bool $sucesso
    ) {
    }
}

final class ContaComExtrato extends ContaBancaria
{
    protected array $historico = [];

    public function depositar(float $valor): void
    {
        parent::depositar($valor);
        $this->registrar('DEPÓSITO', $valor, true);
    }

    public function sacar(float $valor): void
    {
        if ($valor <= 0.0) {
            throw new ValorInvalidoException($valor);
        }
        if ($valor > $this->saldo) {
            throw new SaldoInsuficienteException($this->saldo, $valor);
        }
        $this->saldo -= $valor;
        $this->registrar('SAQUE', $valor, true);
    }

    public function getExtrato(): array
    {
        return $this->historico;
    }

    private function registrar(string $tipo, float $valor, bool $sucesso): void
    {
        $this->historico[] = new Transacao($tipo, $valor, new DateTimeImmutable(), $sucesso);
    }
}

$extrato = [
    new Transacao('DEPÓSITO', 500.0, new DateTimeImmutable(), true),
    new Transacao('SAQUE', 120.0, new DateTimeImmutable(), true),
];

$titular = new Titular('Carlos Lima', '12345678901');
$conta = new ContaComExtrato('0001', '100-1', $titular);
$conta->depositar(500.0);
$conta->sacar(120.0);
$extrato = $conta->getExtrato();

$saldo = array_reduce($extrato, static fn (float $total, Transacao $item): float =>
    $total + ($item->tipo === 'SAQUE' ? -$item->valor : $item->valor), 0.0);

echo "TIPO | VALOR | DATA | SUCESSO" . PHP_EOL;
foreach ($extrato as $item) {
    echo sprintf('%s | R$ %.2f | %s | %s%s', $item->tipo, $item->valor,
        $item->dataHora->format('d/m/Y H:i'), $item->sucesso ? 'SIM' : 'NÃO', PHP_EOL);
}
echo 'Saldo consolidado: R$ ' . number_format($saldo, 2, ',', '.') . PHP_EOL;
