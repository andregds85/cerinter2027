@extends('layouts4.app')
@section('content')
    @include('checklistadm.cnes_lista', ['hospitais' => $hospitais, 'paginaAtual' => 1])
@endsection
