<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\Produto;

final class ProdutoController extends Controller {

    //método para listar os produtos
    public function listar ():void {
        $categoria = trim((string)($_GET['categoria'] ?? ''));
        $produtos = $categoria === '' ? Produto::listarTodos() : Produto::buscarPorCategoria($categoria);
        $this->renderizar('produtos/listar', [
            'titulo'   => 'Catálogo Geral de Insumos',
            'produtos' => $produtos,
            'categoriaSelecionada' => $categoria
        ]);       
    }

    public function detalhar(int $id): void
    {
        $produto = Produto::buscarPorId($id);
        if (!$produto) {
            $this->renderizarJson(['erro' => 'Produto não encontrado.'], 404);
            return;
        }
        $this->renderizarJson($produto);
    }

    public function api(): void
    {
        $this->renderizarJson(['produtos' => Produto::listarTodos()]);
    }

    public function excluir(): void
    {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->renderizarJson(['erro' => 'Falha na validação CSRF.'], 419);
            return;
        }
        Produto::excluir((int)($_POST['id'] ?? 0));
        $this->redirecionar('/produtos');
    }

    //método para renderizar o formulário de cadastro de produtos
    public function formulario(): void {
        $this->renderizar('produtos/criar', [
            'titulo'    => 'Cadastro de Novo Insumo',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }    


    //método para cadastrar produto
    public function salvar(): void {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->renderizar('produtos/criar', ['titulo' => 'Novo Insumo', 'erro' => 'Falha CSRF.']);
            return;
        }
        $nome = trim($_POST['nome'] ?? '');
        $cat  = trim($_POST['categoria'] ?? '');
        $preco = (float)($_POST['preco'] ?? 0.0);
        $est  = (int)($_POST['estoque'] ?? 0);

        if ($nome !== '' && $cat !== '' && $preco > 0.0 && $est >= 0) {
            Produto::salvar($nome, $cat, $preco, $est);
            Logger::info("Novo insumo cadastrado no almoxarifado", ['nome' => $nome, 'categoria' => $cat]);
            $this->redirecionar('/produtos');
        }
        //se tenta cadastrar sem informações, manda uma mensagem de aviso pro usuario
        $this->renderizar('produtos/criar', [
            'titulo'    => 'Novo Insumo',
            'erro'      => 'Preencha todos os campos corretamente.',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }   
}
