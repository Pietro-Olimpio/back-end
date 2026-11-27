# Respostas teóricas: MVC artesanal e Laravel 11

1. O MVC artesanal ensina separação de camadas, front controller, PSR-4,
roteamento, injeção de dependências e proteção das views; o Laravel automatiza
esses mesmos conceitos.
2. No Laravel 11 a configuração central fica em bootstrap/app.php; Kernel e
Handler deixaram de ser o ponto principal do esqueleto padrão.
3. Credenciais no código violam o 12-Factor, vazam no Git e impedem a troca
segura por ambiente; o .env deve fornecer os valores ao config.
4. Trocar APP_KEY invalida sessões, cookies, links assinados e dados cifrados.
Em produção a chave deve ser preservada e rotacionada com planejamento.
5. O document root deve ser public/, evitando exposição de .env, config,
storage, vendor e código-fonte.
6. php arquivo.php executa um script isolado; php artisan inicializa o
container Laravel e disponibiliza comandos do framework.
7. .env.example documenta as variáveis necessárias sem guardar segredos.
8. {{ }} escapa HTML e protege contra XSS; {!! !!} imprime HTML cru e exige
conteúdo confiável.
9. Controller curto respeita responsabilidade única; SQL e regras extensas
devem ficar em models, requests e serviços.
10. Tinker é um REPL para testar configurações, models, factories e consultas
sem criar uma rota temporária.
