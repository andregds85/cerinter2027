@extends('layouts4.app')
@section('content')

<style>
    .relatorio-circulo {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 14px solid #fdba04;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .relatorio-circulo .relatorio-valor {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: #44484b;
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        line-height: 112px;
        text-align: center;
    }

    .relatorio-circulo.total {
        border-color: #ED1C24;
    }

    .relatorio-circulo.homens {
        border-color: #3DB44A;
    }

    .relatorio-circulo.mulheres {
        border-color: #A6CE39;
    }

    .relatorio-circulo.gestantes {
        border-color: #c41219;
    }

    .relatorio-circulo.criancas {
        border-color: #A6CE39;
    }

    .relatorio-circulo.adolescentes {
        border-color: #3DB44A;
    }

    .relatorio-circulo.adultos {
        border-color: #227a32;
    }

    .relatorio-circulo.idosos {
        border-color: #FFF200;
    }

    .relatorio-circulo.acima-do-peso {
        border-color: #ED1C24;
    }

    .relatorio-circulo.vacinados {
        border-color: #3DB44A;
    }

    .relatorio-circulo.risco-baixo {
        border-color: #3DB44A;
    }

    .relatorio-circulo.risco-medio {
        border-color: #FFF200;
    }

    .relatorio-circulo.risco-alto {
        border-color: #ED1C24;
    }

    .relatorio-circulo.disfuncao-renal {
        border-color: #c41219;
    }

    .relatorio-subtitulo {
        margin: 25px 0 20px;
        color: #227a32;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .relatorio-observacao {
        margin-top: 10px;
        color: #6c757d;
        font-size: 13px;
        text-align: center;
    }

    .relatorio-legenda {
        margin-top: 15px;
        text-align: center;
        font-weight: bold;
        color: #212529;
    }

    @media only screen and (max-width: 990px) {
        .relatorio-circulo {
            margin-bottom: 15px;
        }
    }
</style>

<div class="card shadow mb-4">
    <div class="card-body">
        <h5 class="card-title mb-4">Relatório de Checklists Solicitados</h5>

        <div class="row text-center justify-content-center">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo total">
                    <div class="relatorio-valor">{{ $total }}</div>
                </div>
                <div class="relatorio-legenda">Total de Solicitações de Checklist Transporte Seguro</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo homens">
                    <div class="relatorio-valor">{{ $homens }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Homens</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo mulheres">
                    <div class="relatorio-valor">{{ $mulheres }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Mulheres</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo gestantes">
                    <div class="relatorio-valor">{{ $gestantes }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Gestantes</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo criancas">
                    <div class="relatorio-valor">{{ $criancas }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Crianças (&lt;13 anos)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo adolescentes">
                    <div class="relatorio-valor">{{ $adolescentes }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Adolescentes (&gt;12 e &lt;18 anos)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo adultos">
                    <div class="relatorio-valor">{{ $adultos }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Adultos (&ge;18 e &lt;60 anos)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo idosos">
                    <div class="relatorio-valor">{{ $idosos }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Idosos (&ge;60 anos)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo acima-do-peso">
                    <div class="relatorio-valor">{{ $acima_do_peso }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Acima do Peso (IMC &ge; 25)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo vacinados">
                    <div class="relatorio-valor">{{ $vacinados_covid }}</div>
                </div>
                <div class="relatorio-legenda">Pacientes Vacinados (Covid-19)</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo disfuncao-renal">
                    <div class="relatorio-valor">{{ $disfuncao_renal_aguda }}</div>
                </div>
                <div class="relatorio-legenda">Disfunção Renal Aguda (Sim)</div>
            </div>
        </div>

        <h6 class="relatorio-subtitulo">Classificação de Risco do Transporte</h6>

        <div class="row text-center justify-content-center">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo risco-baixo">
                    <div class="relatorio-valor">{{ $risco_baixo }}</div>
                </div>
                <div class="relatorio-legenda">Risco Baixo</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo risco-medio">
                    <div class="relatorio-valor">{{ $risco_medio }}</div>
                </div>
                <div class="relatorio-legenda">Risco Médio</div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="relatorio-circulo risco-alto">
                    <div class="relatorio-valor">{{ $risco_alto }}</div>
                </div>
                <div class="relatorio-legenda">Risco Alto</div>
            </div>
        </div>

        <div class="relatorio-observacao">
            Cálculo do peso ideal baseado no IMC (peso / altura²), considerando acima do peso IMC maior ou igual a 25.
        </div>
    </div>
</div>

<p class="text-center text-primary"><small>CheckList Seguro</small></p>
@endsection
