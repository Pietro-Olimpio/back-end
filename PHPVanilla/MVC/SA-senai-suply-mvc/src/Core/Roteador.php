<?php
declare(strict_types=1);

namespace App\Core;

final class Roteador {
    private array $rotas=[];

    // registrar as rotas no vetor
    public function registrar(string $metodo, string $uri, array $acao, array $guards = []): void {
        $uriNormalizada = '/' . trim($uri, '/');
        $this->rotas[strtoupper($metodo)][$uriNormalizada] = [
            'acao'   => $acao,
            'guards' => $guards
        ];
    }

    // despachar as solicitações para o controller
    public function despachar(string $metodo, string $uri): void {
        $uriLimpa = '/' . trim((string)parse_url($uri, PHP_URL_PATH), '/');
        $metodoHttp = strtoupper($metodo);
        $this->registrarAcesso($metodoHttp, $uriLimpa);

        $rota = $this->localizarRota($metodoHttp, $uriLimpa);
        if ($rota !== null) {
            [$registro, $parametros] = $rota;
            $this->executarGuards($registro['guards']);
            [$classeController, $nomeMetodo] = $registro['acao'];
            $controller = new $classeController();
            $parametros = array_map(
                static fn(string $valor): int|string => ctype_digit($valor) ? (int)$valor : $valor,
                $parametros
            );
            $controller->$nomeMetodo(...array_values($parametros));
            return;
        }
        $this->responderNaoEncontrado();
    }

    private function localizarRota(string $metodo, string $uri): ?array
    {
        foreach ($this->rotas[$metodo] ?? [] as $padrao => $registro) {
            $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?<$1>[^/]+)', $padrao);
            if (preg_match('#^' . $regex . '$#', $uri, $dados)) {
                return [$registro, array_filter($dados, 'is_string', ARRAY_FILTER_USE_KEY)];
            }
        }
        return null;
    }

    private function registrarAcesso(string $metodo, string $uri): void
    {
        $diretorio = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }
        $linha = sprintf(
            "[%s] [IP: %s] %s %s%s",
            date('Y-m-d H:i:s'), $_SERVER['REMOTE_ADDR'] ?? 'CLI', $metodo, $uri, PHP_EOL
        );
        file_put_contents($diretorio . '/acessos.log', $linha, FILE_APPEND | LOCK_EX);
    }

    // executar o guard (private)
    private function executarGuards(array $guards): void {
        foreach ($guards as $guard) {
            [$classeGuard, $argumentos] = $guard;
            $classeGuard::proteger($argumentos ?? []);
        }
    }

    // resposta para o não encontrado
    private function responderNaoEncontrado(): void {
        http_response_code(404);
        echo "<h1 style='font-family:sans-serif;text-align:center;margin-top:50px;'>404 — Rota Nao Encontrada</h1>";
        echo "<p style='font-family:sans-serif;text-align:center;'><a href='/'>Voltar para o Inicio</a></p>";
    }
    
}
