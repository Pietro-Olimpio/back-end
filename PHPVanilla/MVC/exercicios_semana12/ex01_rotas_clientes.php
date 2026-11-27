<?php
declare(strict_types=1);

// Demonstração das constraints compostas usadas no laboratório Laravel.
$rotas = [
    ['GET', '/clientes/{cliente}/contratos/{ano}', 'clientes.contratos'],
    ['GET', '/clientes/origem', 'clientes.origem'],
    ['PATCH', '/clientes/{id}/status', 'clientes.status'],
];

foreach ($rotas as $rota) {
    echo implode(' | ', $rota) . PHP_EOL;
}
