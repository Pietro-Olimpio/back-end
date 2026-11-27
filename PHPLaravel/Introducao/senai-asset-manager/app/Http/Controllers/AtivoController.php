<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Ativo;

class AtivoController extends Controller
{
    /**
     * Método index() - Retorna a view com as métricas mokadas
     */
    public function index():View {
        $metricas = [
            "totalAtivos"   => 42,
            "emOperacao"    => 37,
            "emManutencao"  => 4,
            "parados"       => 1,
            "taxaEficiencia"=> 88.5
        ];

        return view("ativos.index", [
            "metricas" => $metricas,
            "titulo"    => "Painel Geral de Ativos Industriais"
        ]);
    }

    // método para retornar o status do servidor em um json
    public function status(): JsonResponse {
        return response()->json([
            "plataforma" => config("app.name"),
            "ambiente"  => config("app.env"),
            "version_php" => PHP_VERSION,
            "status" => "ONLINE",
            "timestamp" => now()->toIso8601String()
        ]);
    }

    /** Retorna a telemetria resumida dos setores fabris. */
    public function setores(): JsonResponse
    {
        return response()->json(["setores" => [
            ["nome" => "Usinagem", "maquinas" => 18, "eficiencia_media" => 91.4],
            ["nome" => "Estamparia", "maquinas" => 12, "eficiencia_media" => 87.8],
            ["nome" => "Montagem Robótica", "maquinas" => 15, "eficiencia_media" => 93.1],
        ]]);
    }

    /** Exibe detalhes técnicos de um ativo simulado. */
    public function detalhar(string $codigo): JsonResponse
    {
        $ativos = [
            "PAT-001" => ["tensao" => "220V", "horas_uso" => 1240],
            "PAT-002" => ["tensao" => "380V", "horas_uso" => 980],
        ];
        if (!preg_match('/^PAT-[0-9]{3}$/', $codigo)) {
            return response()->json(["erro" => "Código de ativo inválido."], 404);
        }
        return isset($ativos[$codigo])
            ? response()->json(["codigo" => $codigo, "detalhes" => $ativos[$codigo]])
            : response()->json(["erro" => "Ativo não encontrado."], 404);
    }

    /** Retorna o estado mínimo usado pelo monitoramento da infraestrutura. */
    public function healthz(): JsonResponse
    {
        return response()->json([
            "status" => "UP",
            "uptime_segundos" => (int) (microtime(true) - LARAVEL_START),
            "memoria_mb" => round(memory_get_usage(true) / 1024 / 1024, 2),
        ]);
    }

    /** Retorna a quantidade de ativos operacionais para o Artisan. */
    public static function totalOperacionais(): int
    {
        try {
            return Ativo::where("status", "OPERACIONAL")->count();
        } catch (\Throwable) {
            return 37;
        }
    }

}
