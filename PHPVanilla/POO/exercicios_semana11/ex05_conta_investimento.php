<?php
declare(strict_types=1);

final class ContaInvestimento
{
    public function __construct(private float $saldo)
    {
    }

    public function aplicar(float $valor): void
    {
        if ($valor <= 0.0) {
            throw new InvalidArgumentException('Valor de aplicação inválido.');
        }
        $this->saldo += $valor;
    }

    public function resgatar(
        float $valor,
        ?ContaCorrenteDestino $destino = null,
        int $diasAplicacao = 0
    ): float
    {
        if ($valor <= 0.0 || $valor > $this->saldo) {
            throw new RuntimeException('Saldo insuficiente para resgate.');
        }
        $iof = $diasAplicacao < 30 ? 0.0038 : 0.0;
        $ir = match (true) {
            $diasAplicacao <= 180 => 0.225,
            $diasAplicacao <= 360 => 0.20,
            $diasAplicacao <= 720 => 0.175,
            default => 0.15,
        };
        $liquido = $valor * (1 - $iof - $ir);
        $this->saldo -= $valor;
        $destino?->depositar($liquido);
        return $liquido;
    }
}

final class ContaCorrenteDestino
{
    public function __construct(private float $saldo = 0.0)
    {
    }

    public function depositar(float $valor): void
    {
        $this->saldo += $valor;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }
}

$conta = new ContaInvestimento(15000.0);
$corrente = new ContaCorrenteDestino();
$liquido = $conta->resgatar(1000.0, $corrente);
echo 'Resgate líquido: R$ ' . number_format($liquido, 2, ',', '.') . PHP_EOL;
echo 'Saldo creditado na corrente: R$ ' . number_format($corrente->saldo(), 2, ',', '.') . PHP_EOL;
