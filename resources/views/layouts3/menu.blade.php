<li><a class="nav-link" href="{{ url('/') }}">Inicio</a></li>
<li><a class="nav-link" href="{{ url('checklist') }}">Solicitar CheckList Seguro</a></li>
<li><a class="nav-link" href="{{ url('minhassolicitacoes') }}">Minhas Solicitações</a></li>
<li><a class="nav-link {{ request()->routeIs('app.android') ? 'active' : '' }}" href="{{ route('app.android') }}"> APP Android</a></li>
<li><a class="nav-link {{ request()->routeIs('documentacao*') ? 'active' : '' }}" href="{{ route('documentacao') }}" target="_blank" rel="noopener"> Documentação</a></li>












