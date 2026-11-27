<?php

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\FornecedorController;
use Illuminate\Support\Facades\Route;

//Rota Principal da Minha aplicação : Dashboard de Ativos Fabris
Route::get("/", [AtivoController::class, "index"])->name("ativos.index");

//Rota de Infraestrutura para exibir o status  em um json
Route::get("/status", [AtivoController::class, "status"])->name("ativos.status");
Route::get("/setores", [AtivoController::class, "setores"])->name("ativos.setores");
Route::get("/ativos/{codigo}", [AtivoController::class, "detalhar"])
    ->name("ativos.detalhar")->where("codigo", "[A-Za-z0-9-]+");
Route::get("/healthz", [AtivoController::class, "healthz"])->name("healthz");

// Rota Customizada para a busca por setor 
Route::get("/clientes/setor/{setor?}" , [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");
Route::get("/clientes/{cliente}/contratos/{ano}", [ClienteController::class, "contratosPorAno"])
    ->name("clientes.contratos")->whereNumber("cliente")->where("ano", "[0-9]{4}");
Route::get("/clientes/origem", [ClienteController::class, "origemRequisicao"])->name("clientes.origem");
Route::patch("/clientes/{id}/status", [ClienteController::class, "alterarStatus"])
    ->name("clientes.status")->whereNumber("id");

//Laravel possui uma técnica de criação de rotas usando o resources
// Rota Restful com identificador numerico (GET/clientes; Get/clientes/id; POST/clientes; PUT/clientes/id; DELETE/clientes/id)
Route::resource("clientes", ClienteController::class)->whereNumber("cliente");

Route::resource("fornecedores", FornecedorController::class)->only(["index", "show"]);

Route::prefix("admin")->name("admin.")->group(function (): void {
    Route::get("auditoria/clientes", [ClienteController::class, "auditoriaAtivos"])
        ->name("auditoria.clientes");
});

// Módulo de Produtos : Rota Restful (GET/produtos; GET/produtos/id; POST/produtos; PUT/produtos/id; DELETE/produtos/id)
Route::resource("produtos", ProdutoController::class)->whereNumber("produtos");

