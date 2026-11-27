<?php
declare(strict_types=1);

require_once __DIR__ . '/../SAPOO/src/Dominio/Titular.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/ContaException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/SaldoInsuficienteException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/ValorInvalidoException.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/ContaBancaria.php';

interface NotificadorInterface
{
    public function notificar(Titular $titular, string $mensagem): bool;
}

final class NotificadorEmail implements NotificadorInterface
{
    public function notificar(Titular $titular, string $mensagem): bool
    {
        echo "E-mail para {$titular->nome}: {$mensagem}" . PHP_EOL;
        return true;
    }
}

final class NotificadorSMS implements NotificadorInterface
{
    public function notificar(Titular $titular, string $mensagem): bool
    {
        echo "SMS para {$titular->nome}: {$mensagem}" . PHP_EOL;
        return true;
    }
}

final class NotificadorWhatsApp implements NotificadorInterface
{
    public function notificar(Titular $titular, string $mensagem): bool
    {
        echo "WhatsApp para {$titular->nome}: {$mensagem}" . PHP_EOL;
        return true;
    }
}

final class ContaNotificavel extends ContaBancaria
{
    private array $notificadores = [];

    public function adicionarNotificador(NotificadorInterface $notificador): void
    {
        $this->notificadores[] = $notificador;
    }

    public function depositar(float $valor): void
    {
        parent::depositar($valor);
        $this->notificar('Depósito realizado.');
    }

    public function sacar(float $valor): void
    {
        if ($valor <= 0.0 || $valor > $this->saldo) {
            throw new ValorInvalidoException($valor);
        }
        $this->saldo -= $valor;
        $this->notificar('Saque realizado.');
    }

    private function notificar(string $mensagem): void
    {
        foreach ($this->notificadores as $notificador) {
            $notificador->notificar($this->titular, $mensagem);
        }
    }
}

$titular = new Titular('Bruna Souza', '12345678901');
$conta = new ContaNotificavel('0001', '101-1', $titular, 100.0);
$conta->adicionarNotificador(new NotificadorEmail());
$conta->adicionarNotificador(new NotificadorSMS());
$conta->adicionarNotificador(new NotificadorWhatsApp());
$conta->depositar(50.0);
$conta->sacar(20.0);
$notificadores = [];
foreach ($notificadores as $notificador) {
    $notificador->notificar($titular, 'Operação bancária realizada.');
}
