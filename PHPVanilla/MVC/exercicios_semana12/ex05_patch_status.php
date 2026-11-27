<?php
declare(strict_types=1);

// Simula a alternância exclusiva do status do cliente.
$status = 'ATIVO';
$status = $status === 'ATIVO' ? 'SUSPENSO' : 'ATIVO';
echo 'Novo status: ' . $status . PHP_EOL;
