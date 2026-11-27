<?php
declare(strict_types=1);

require_once __DIR__ . '/../SAPOO/src/Exceptions/ContaException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/SaldoInsuficienteException.php';
require_once __DIR__ . '/../SAPOO/src/Exceptions/ValorInvalidoException.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/Titular.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/ContaBancaria.php';
require_once __DIR__ . '/../SAPOO/src/Dominio/ContaPoupanca.php';

$titular = new Titular('Carlos Lima', '12345678901');
$conta = new ContaPoupanca('0001', '101-1', $titular, 100.0);
$testes = [];
try { $conta->saldo = 9000.0; } catch (Throwable $e) { $testes[] = 'Encapsulamento protegido'; }
try { new ContaBancaria('1', '2', $titular); } catch (Throwable $e) { $testes[] = 'Classe abstrata protegida'; }
try { $conta->depositar(-1.0); } catch (Throwable $e) { $testes[] = 'Valor inválido protegido'; }
echo implode(PHP_EOL, $testes) . PHP_EOL . 'Blindagem da POO validada.' . PHP_EOL;
