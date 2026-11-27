<?php
declare(strict_types=1);

final class ContaCorrente extends ContaBancaria
{
    public function __construct(
        string $agencia,
        string $numeroConta,
        Titular $titular,
        float $saldoInicial = 0.0,
        private readonly float $limiteChequeEspecial = 0.0
    ) {
        parent::__construct($agencia, $numeroConta, $titular, $saldoInicial);
    }

    public function sacar(float $valor): void
    {
        if ($valor <= 0.0) {
            throw new ValorInvalidoException($valor);
        }
        if ($valor > $this->saldo + $this->limiteChequeEspecial) {
            throw new SaldoInsuficienteException($this->saldo, $valor);
        }
        $this->saldo -= $valor;
    }

    public function getLimiteChequeEspecial(): float
    {
        return $this->limiteChequeEspecial;
    }
}
