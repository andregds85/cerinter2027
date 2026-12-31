<?php

namespace App\Http\Controllers;

use App\Support\CnesHospitais;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class CnesController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:administrador-list|administrador-create|administrador-edit|administrador-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:administrador-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:administrador-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:administrador-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        return view('checklistadm.cnes', [
            'hospitais' => CnesHospitais::pagina1(),
        ]);
    }

    /**
     * Proxy JSON para a API publica do CNES/DATASUS.
     *
     * A API do Governo nao envia cabecalhos CORS, por isso o navegador nao
     * consegue consulta-la diretamente. Este endpoint busca o dado no
     * servidor, guarda em cache por 24h e devolve JSON para o JavaScript.
     */
    public function estabelecimento(Request $request, string $id): JsonResponse
    {
        if (! ctype_digit($id)) {
            return response()->json(['erro' => 'Codigo CNES invalido.'], 422);
        }

        try {
            $dados = Cache::remember(
                "cnes:estabelecimento:{$id}",
                now()->addHours(24),
                function () use ($id) {
                    $resposta = Http::timeout(15)
                        ->acceptJson()
                        ->get("https://apidadosabertos.saude.gov.br/cnes/estabelecimentos/{$id}");

                    if ($resposta->failed()) {
                        throw new \RuntimeException('Falha ao consultar o CNES: HTTP ' . $resposta->status());
                    }

                    return $resposta->json();
                }
            );

            if (! is_array($dados) || empty($dados)) {
                return response()->json(['erro' => 'Estabelecimento nao encontrado no CNES.'], 404);
            }

            return response()->json($dados);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'erro' => 'Nao foi possivel consultar os dados do CNES agora. Tente novamente em instantes.',
            ], 502);
        }
    }
}
