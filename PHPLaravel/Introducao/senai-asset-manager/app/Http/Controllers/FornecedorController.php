<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FornecedorController extends Controller
{
    /** Lista os fornecedores disponíveis para consulta. */
    public function index(): View
    {
        return view("fornecedores.index", ["titulo" => "Fornecedores"]);
    }

    /** Exibe um fornecedor pelo identificador numérico. */
    public function show(int $fornecedor): View
    {
        return view("fornecedores.show", ["titulo" => "Fornecedor #{$fornecedor}"]);
    }
}
