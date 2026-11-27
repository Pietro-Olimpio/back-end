<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Listar todos os produtos cadastrados
     */
    public function index(): View
    {
        return view("produtos.index", [
            "produtos" => Produto::all(),
            "titulo"   => "Catálogo de Produtos"
        ]);
    }

    /**
     * Exibir o formulário de cadastro de novos produtos
     */
    public function create(): View
    {
        return view("produtos.create", [
            "titulo" => "Novo Cadastro de Produto"
        ]);
    }

    /**
     * Salva o novo produto no BD injetado pela request POST
     * Injeção por Dependência Request para pegar informações do Formulário
     */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            "nome"       => "required|min:3|unique:produtos,nome",
            "fabricante" => "required|min:3",
            "quantidade" => "required|integer|min:0",
            "preco"      => "required|numeric|min:0"
        ]);

        Produto::create($dados);
        return redirect()->route("produtos.index")->with("sucesso", "Produto cadastrado com sucesso");
    }

    /**
     * Exibir os detalhes de um produto específico
     */
    public function show(int $id): View
    {
        //busca as informações do produto no BD
        //findOrFail => retorna a mensagem de erro caso não encontre o produto
        $produto = Produto::findOrFail($id);

        //se encontrado => abre uma tela com as info do produto
        return view("produtos.show", [
            "produto" => $produto,
            "titulo"  => "Ficha do Produto: {$produto["nome"]}"
        ]);
    }

    /**
     * Exibir (view) o formulário de edição de um produto
     */
    public function edit(int $id): View
    {
        $produto = Produto::findOrFail($id);

        return view("produtos.edit", [
            "produto" => $produto,
            "titulo"  => "Editar Produto: {$produto["nome"]}"
        ]);
    }

    /**
     * Atualizar os dados do produto - Method Spoofing (@method PUT)
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            "nome"       => "required|min:3",
            "fabricante" => "required|min:3",
            "quantidade" => "required|integer|min:0",
            "preco"      => "required|numeric|min:0"
        ]);

        Produto::findOrFail($id)->update($dados);
        return redirect()->route("produtos.show", $id)->with("sucesso", "Dados atualizados com sucesso!");
    }

    /**
     * Remove o produto via @method DELETE
     */
    public function destroy(int $id): RedirectResponse
    {
        Produto::findOrFail($id)->delete();
        return redirect()->route("produtos.index")->with("sucesso", "Produto Removido do Sistema");
    }
}
