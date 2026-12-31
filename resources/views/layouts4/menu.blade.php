<li><a class="nav-link" href="{{ url('/') }}">Inicio</a></li>
<li><a class="nav-link" href="{{ route('users.index') }}">Usuários</a></li>
<li><a class="nav-link" href="{{ route('roles.index') }}">Grupos</a></li>
<li><a class="nav-link" href="{{ url('/checklistadm') }}">CheckList Seguro</a></li>


<li><a class="nav-link" href="{{ url('/apaga') }}">Zerar monitoramento</a></li>
<li><a class="nav-link" href="{{ url('/temporeal') }}">Solicitações em Tempo Real</a></li>
<li><a class="nav-link" href="{{ url('/relatorio') }}">Relatório</a></li>


<li><a class="nav-link" href="{{ url('/cnes') }}">Hospitais / Dados Cnes  </a></li>
<li><a class="nav-link {{ request()->routeIs('app.android') ? 'active' : '' }}" href="{{ route('app.android') }}"> APP Android</a></li>
<li><a class="nav-link {{ request()->routeIs('documentacao*') ? 'active' : '' }}" href="{{ route('documentacao') }}" target="_blank" rel="noopener"> Documentação</a></li>







