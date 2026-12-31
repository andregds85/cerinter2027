@extends('layouts.app')

@section('title', 'Cerinter SC | Central de Transporte e Transferência de Pacientes – SES/SC')
@section('meta_description', 'Cerinter SC – Central de Transporte e Transferência de Pacientes da Secretaria de Estado da Saúde de Santa Catarina (SES/SC). Transporte terrestre e aéreo de pacientes, regulação e monitoramento em tempo real.')
@section('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center">{{ __('Cerinter @ Secretaria de Estado de Saúde') }}</div>
                <div class="card-header"><img src="img/ambulancia.jpg"> Transporte Terrestre</div>
                <br>

                <br>
                <div class="card-header"><img src="img/3.gif"> </div>


                <br>
                <!--
                <div class="card-header"><img src="img/aereo.jpg"> Transporte Aero (Modal em Breve)
                </div> -->

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                </div>
         
            </div>
        </div>
    </div>
</div>






@endsection



