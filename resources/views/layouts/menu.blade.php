<li><a class="nav-link" href="{{ url('/') }}">Inicio</a></li>
<li><a class="nav-link" href="{{ url('users') }}"> Administrador</a></li>
<li><a class="nav-link" href="{{ url('solicitante') }}"> Solicitante</a></li>
<li><a class="nav-link" href="{{ url('/register') }}"> Registro de Usuário</a></li>
<li><a class="nav-link" href="{{ url('/password/reset') }}"> Esqueci minha Senha</a></li>
<li><a class="nav-link {{ request()->routeIs('app.android') ? 'active' : '' }}" href="{{ route('app.android') }}"> APP Android</a></li>
<li><a class="nav-link {{ request()->routeIs('documentacao*') ? 'active' : '' }}" href="{{ route('documentacao') }}" target="_blank" rel="noopener"> Documentação</a></li>








