<?php
declare(strict_types=1);

require_once __DIR__ . '/../SAPOO/src/Exceptions/ContaException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/SaldoInsuficienteException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/ValorInvalidoException.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/Titular.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/ContaBancaria.php';

final class ContaSalario extends ContaBancaria
{
    private int $saquesNoMes = 0;

    public function __construct(
        string $agencia,
        string $numeroConta,
        Titular $titular,
        public readonly string $cnpjEmpregador,
        float $saldoInicial = 0.0
    ) {
        parent::__construct($agencia, $numeroConta, $titular, $saldoInicial);
    }

    public function depositarDoEmpregador(string $cnpj, float $valor): void
    {
        if ($cnpj !== $this->cnpjEmpregador) {
            throw new RuntimeException('Depósito permitido somente ao empregador autenticado.');
        }
        parent::depositar($valor);
    }

    public function depositar(float $valor): void
    {
        throw new RuntimeException('Use depositarDoEmpregador para esta conta.');
    }

    public function sacar(float $valor): void
    {
        $taxa = ++$this->saquesNoMes > 2 ? 4.0 : 0.0;
        if ($valor + $taxa > $this->getSaldo()) {
            throw new SaldoInsuficienteException($this->getSaldo(), $valor + $taxa);
        }
        $this->saldo -= $valor + $taxa;
    }

    public function transferir(float $valor, ContaBancaria $destino): void
    {
        if ($destino->titular !== $this->titular) {
            throw new RuntimeException('Transferência restrita ao mesmo titular.');
        }
        parent::transferir($valor, $destino);
    }
}

$titular = new Titular('Ana Silva', '12345678901');
$conta = new ContaSalario('0001', '100-1', $titular, '12.345.678/0001-90');
$conta->depositarDoEmpregador('12.345.678/0001-90', 1000.0);
echo 'Saldo: R$ ' . number_format($conta->getSaldo(), 2, ',', '.') . PHP_EOL;
