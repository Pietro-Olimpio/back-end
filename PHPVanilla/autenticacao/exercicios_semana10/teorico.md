# Respostas teóricas: sessões, cookies e autenticação

1. **Stateless:** HTTP não guarda o estado entre requisições; cookies e sessões
associam cada requisição a um usuário autenticado.
2. **Cookies e sessão:** o cookie fica no navegador e a sessão fica no servidor.
Informações confidenciais devem permanecer na sessão.
3. **HttpOnly:** impede que JavaScript leia o cookie de sessão, reduzindo o risco
de roubo do identificador em um XSS.
4. **SameSite=Lax:** limita o envio do cookie em navegações cross-site e reduz
ataques CSRF sem quebrar links comuns.
5. **Fixação de sessão:** o atacante tenta impor um identificador conhecido;
session_regenerate_id(true) troca o identificador após o login.
6. **MD5 e SHA-256:** são rápidos demais para senhas; tabelas pré-computadas e
GPU testam muitas combinações por segundo.
7. **Salt:** valor aleatório incluído no hash; senhas iguais produzem hashes
distintos e inutilizam tabelas pré-computadas reutilizadas.
8. **Argon2id e Bcrypt:** ambos são adequados, mas Argon2id permite custo de
memória, dificultando paralelismo em GPUs e ASICs.
9. **Timing:** password_verify() compara o hash usando uma verificação segura e
respeita o formato e o custo gravados no próprio hash.
