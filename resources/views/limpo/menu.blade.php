<li><a class="nav-link" href="{{ url('/') }}">Inicio</a></li>
<li><a class="nav-link" href="{{ route('users.index') }}">Usuários</a></li>
<li><a class="nav-link {{ request()->routeIs('app.android') ? 'active' : '' }}" href="{{ route('app.android') }}"> APP Android</a></li>





