<?php

namespace App\Http\Controllers;

use App\Models\Relatorio;

class RelatorioController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:administrador-list|administrador-create|administrador-edit|administrador-delete', ['only' => ['index', 'show']]);
    }

    public function index()
    {
        $resumo = Relatorio::resumo();

        return view('relatorio.index', [
            'total' => $resumo['total'],
            'homens' => $resumo['homens'],
            'mulheres' => $resumo['mulheres'],
            'gestantes' => $resumo['gestantes'],
            'criancas' => $resumo['criancas'],
            'adolescentes' => $resumo['adolescentes'],
            'adultos' => $resumo['adultos'],
            'idosos' => $resumo['idosos'],
            'acima_do_peso' => $resumo['acima_do_peso'],
            'vacinados_covid' => $resumo['vacinados_covid'],
            'disfuncao_renal_aguda' => $resumo['disfuncao_renal_aguda'],
            'risco_baixo' => $resumo['risco_baixo'],
            'risco_medio' => $resumo['risco_medio'],
            'risco_alto' => $resumo['risco_alto'],
        ]);
    }
}
