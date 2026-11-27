# Parte A: Questões Teóricas de Fixação (Laravel)

---

## 1. Semântica RESTful: por que exclusão nunca deve usar GET?

Pela semântica do HTTP, o método **GET é "seguro"**: ele deve apenas *ler* dados, sem alterar o estado do servidor. Quem consome uma URL GET (navegador, cache, proxy, extensão, robô) assume que pode chamá-la quantas vezes quiser sem causar efeitos colaterais.

**Risco associado aos robôs de busca:** crawlers como o Googlebot navegam seguindo todos os links (`<a href>`) que encontram. Se existir um link como `/clientes/5/excluir`, o robô vai "clicar" nele automaticamente e **apagar registros sem que ninguém tenha pedido**. O mesmo vale para *prefetch* de navegadores, pré-visualização de links e extensões de acessibilidade.

Além disso, URLs GET ficam em histórico, logs e cache, e podem ser disparadas por uma simples tag `<img src="...">` em outro site (o que facilita ataques CSRF). Por isso a exclusão deve usar **DELETE** (ou POST com *method spoofing*), protegido por token CSRF.

---

## 2. Idempotência: PUT vs POST

**Idempotência** significa que executar a mesma requisição **uma vez ou N vezes produz o mesmo estado final no servidor**. O resultado não "acumula" a cada repetição.

- **PUT** substitui o recurso inteiro em uma URI conhecida (`PUT /clientes/5` com os dados completos). Se você enviar a mesma requisição 10 vezes, o cliente 5 terminará com os mesmos dados da primeira vez. Logo, é **idempotente**.
- **POST** normalmente *cria* um novo recurso (`POST /clientes`). Cada chamada gera um novo registro, com novo ID. Repetir 10 vezes cria 10 clientes. Logo, **não é idempotente**.

Na prática: se a conexão cair e o cliente reenviar um PUT, não há problema. Se reenviar um POST, pode haver duplicidade (por isso existem técnicas como *idempotency keys* em pagamentos).

> Observação: GET, PUT e DELETE são idempotentes; POST e PATCH, em geral, não são.

---

## 3. As 7 ações do Resource Controller

O comando `php artisan make:controller ClienteController --resource` gera:

| # | Método | Verbo + URI | Responsabilidade |
|---|--------|-------------|------------------|
| 1 | `index()` | GET `/clientes` | **Listar** todos os recursos (com paginação/filtros, se houver). |
| 2 | `create()` | GET `/clientes/create` | **Exibir o formulário** de criação (não grava nada). |
| 3 | `store(Request $request)` | POST `/clientes` | **Receber os dados** do formulário, validar e **gravar** o novo recurso. |
| 4 | `show($id)` | GET `/clientes/{id}` | **Exibir um** recurso específico. |
| 5 | `edit($id)` | GET `/clientes/{id}/edit` | **Exibir o formulário de edição**, já preenchido com os dados atuais. |
| 6 | `update(Request $request, $id)` | PUT/PATCH `/clientes/{id}` | **Validar e atualizar** o recurso existente. |
| 7 | `destroy($id)` | DELETE `/clientes/{id}` | **Excluir** o recurso. |

Todas elas são registradas de uma só vez com `Route::resource('clientes', ClienteController::class);`.

---

## 4. Injeção de Dependências: como o `Request` chega ao controller

O Laravel possui o **Service Container** (container de inversão de controle). Quando uma rota é executada, o framework usa **Reflection** do PHP para inspecionar a assinatura do método do controller, por exemplo:

```php
public function store(Request $request) { ... }
```

Ao ver o *type-hint* `Request`, o container identifica que o método depende dessa classe, **resolve** (instancia ou busca a instância já criada para a requisição atual, preenchida com os dados do HTTP) e **injeta** o objeto no parâmetro. Esse processo é chamado de **autowiring** (resolução automática).

Por isso não precisamos escrever `new Request()`: o container constrói o objeto, cuida das dependências dele e entrega pronto. Isso vale para qualquer classe com type-hint (Models, Services, Form Requests etc.), e podemos misturar com parâmetros de rota (`$id`).

**Vantagens:** menos acoplamento, código mais limpo e fácil de testar (é possível trocar a dependência por um *mock*).

---

## 5. Method Spoofing

**Por quê:** o HTML5 só define dois métodos para o atributo `method` de um `<form>`: **GET** e **POST**. Qualquer outro valor (`put`, `delete`) é ignorado e tratado como GET. Portanto, o navegador não consegue enviar PUT/DELETE nativamente por formulários convencionais (isso só é possível via JavaScript, com `fetch`/AJAX).

**Como o Laravel contorna:** o formulário é enviado como **POST** e inclui um campo oculto chamado `_method` com o verbo desejado. O Laravel lê esse campo e **trata a requisição como se fosse PUT/PATCH/DELETE** ao fazer o roteamento. Na Blade usa-se a diretiva `@method`:

```blade
<form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Excluir</button>
</form>
```

O HTML gerado contém `<input type="hidden" name="_method" value="DELETE">`.

---

## 6. Ataques CSRF e a diretiva `@csrf`

**CSRF (Cross-Site Request Forgery)** é um ataque em que um site malicioso faz o navegador de um usuário **já autenticado** em outro sistema enviar uma requisição indesejada (por exemplo, transferir dinheiro ou excluir uma conta). Como o navegador envia automaticamente os cookies de sessão da vítima, o servidor acredita que a ação é legítima.

**Como o `@csrf` protege:**

1. O Laravel gera um **token aleatório e único** por sessão do usuário.
2. A diretiva `@csrf` insere no formulário um campo oculto: `<input type="hidden" name="_token" value="...">`.
3. Ao receber uma requisição POST/PUT/PATCH/DELETE, o middleware de verificação de CSRF **compara o token enviado com o token guardado na sessão**.
4. Se não existir ou não bater, a requisição é rejeitada com **erro 419 (Page Expired)**.

Um site malicioso **não consegue ler o token** (a política de mesma origem do navegador impede), então não consegue forjar uma requisição válida em nome do usuário.

---

## 7. Constraints de Rota

Métodos como `whereNumber('id')` e `whereAlphaNumeric('codigo')` **restringem o formato** dos parâmetros de rota, usando expressões regulares por trás dos panos. Servem para:

- **Validar o parâmetro já na rota**, antes de chegar ao controller;
- Evitar que valores inesperados (`/clientes/abc`) cheguem ao banco de dados;
- **Desambiguar rotas** parecidas (ex.: `/clientes/{id}` numérico vs. `/clientes/{slug}`);
- Melhorar a segurança e reduzir tratamento de erro manual.

```php
Route::get('/clientes/{id}', [ClienteController::class, 'show'])->whereNumber('id');
Route::get('/produtos/{codigo}', [ProdutoController::class, 'show'])->whereAlphaNumeric('codigo');
```

**Status retornado:** quando o formato é violado, a rota simplesmente **não "casa"** com a URL, e o Laravel responde com **404 Not Found**.

---

## 8. Rotas Nomeadas: vantagens de `route('clientes.show', $id)`

Duas vantagens corporativas:

1. **Manutenibilidade / desacoplamento:** se a URI mudar (ex.: de `/clientes/{id}` para `/customers/{id}`), basta alterar **em um único lugar** (o arquivo de rotas). Todas as views, redirects e links que usam o *nome* continuam funcionando, sem busca e substituição em dezenas de arquivos. Isso reduz bugs e *links quebrados*.
2. **Segurança e padronização na geração de URLs:** o helper monta a URL corretamente (parâmetros, escape, prefixos de grupo, domínio, query string), evita erros de digitação em strings soltas e deixa o código mais legível e fácil de revisar em equipe, já que o nome expressa a *intenção* (`clientes.show`) e não o caminho.

---

## 9. Single Responsibility no Controller e o limite de 20 linhas

O controller deve ser apenas um **orquestrador HTTP**: recebe a requisição, delega o trabalho e devolve a resposta. Pelo **Princípio da Responsabilidade Única (SRP)**, regras de validação extensas, regras de negócio e acesso a dados não devem ficar acumuladas nele.

Se a validação for escrita inline com muitas regras e mensagens, a função estoura rapidamente o limite de 20 linhas e passa a misturar responsabilidades. Para manter o método enxuto:

- Usar `$request->validate([...])` apenas quando as regras forem **curtas**;
- Preferir **Form Requests** (`php artisan make:request StoreClienteRequest`), que movem regras, mensagens e autorização para uma classe própria. O controller fica assim:

```php
public function store(StoreClienteRequest $request)
{
    $cliente = Cliente::create($request->validated());

    return redirect()->route('clientes.show', $cliente->id);
}
```

**Benefícios:** métodos curtos e legíveis, regras de validação reaproveitáveis (store/update), testes mais simples e menor risco de conflito em equipe.

---

## 10. A ferramenta `route:list`

O comando `php artisan route:list` lista **todas as rotas registradas** da aplicação, mostrando para cada uma: **verbo HTTP, URI, nome da rota, ação (controller@método) e middlewares**.

Como ajuda equipes multidisciplinares:

- **Documentação viva:** substitui planilhas manuais; mostra exatamente o que existe no código, sempre atualizado. O front-end, QA e outros times sabem quais endpoints e verbos podem consumir.
- **Auditoria e segurança:** permite conferir quais rotas estão protegidas por `auth`, `throttle` etc., e identificar rotas expostas, duplicadas ou sem nome.
- **Depuração:** ajuda a descobrir conflitos de URI e verificar se `Route::resource` gerou as 7 rotas esperadas.
- **Filtros e exportação:** `--path=clientes`, `--name=clientes`, `--method=GET`, `-v` (mostra middlewares completos) e `--json` (para gerar documentação ou integrar com outras ferramentas).

```bash
php artisan route:list --path=clientes
```