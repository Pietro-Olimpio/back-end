<?php
declare(strict_types=1);

// O formulário real envia o identificador por POST e exige confirmação.
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.' . PHP_EOL);
}
echo "Produto {$id} pronto para exclusão segura via POST." . PHP_EOL;
