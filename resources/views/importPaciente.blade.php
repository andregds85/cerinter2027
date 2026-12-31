@extends('layouts.app')
@section('content')

<div class="container">
    <h6>Exporta Pacientes EXCEL</h6>
    <form action="{{ url('importpacie') }}" method="POST" name="importform"
      enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <a class="btn btn-info" href="{{ url('exportpacie') }}">Exportar Arquivo</a>
        </div>
    </form>
</div>

@endsection
