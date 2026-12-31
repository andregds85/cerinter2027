@extends('limpo.app')
@section('content')

@if (count($errors) > 0)
  <div class="alert alert-danger">
    <strong>Ops!</strong> Houve alguns Problemas com a sua entrada<br><br>
    <ul>
       @foreach ($errors->all() as $error)
         <li>{{ $error }}</li>
       @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('users.store') }}">
    @csrf
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nome:</strong>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nome" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Email:</strong>
                <input type="text" name="email" value="{{ old('email') }}" placeholder="Email" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Senha:</strong>
                <input type="password" name="password" placeholder="Senha" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Confirmar Senha:</strong>
                <input type="password" name="confirm-password" placeholder="Confirmar Senha" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Grupo:</strong>
                <select name="roles[]" class="form-control" multiple>
                    @foreach($roles as $key => $label)
                        <option value="{{ $key }}" {{ in_array($key, old('roles', [])) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Enviar</button>
        </div>
    </div>
</form>

<p class="text-center text-primary"><small>Usuarios</small></p>
@endsection
