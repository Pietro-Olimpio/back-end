<?php
declare(strict_types=1);

// Apenas index e show são publicados no resource parcial.
$rotas = [
    'GET /fornecedores' => 'fornecedores.index',
    'GET /fornecedores/{fornecedor}' => 'fornecedores.show',
];

foreach ($rotas as $uri => $nome) {
    echo sprintf('%s => %s%s', $uri, $nome, PHP_EOL);
}
