<header>
        <h1>Prueba</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                </li>
                <li><a
                        href="{{ route('cursos.index') }}"class="{{ request()->routeIs('cursos.*') ? 'active' : '' }}">Curso</a>
                </li>
                <li><a
                        href="{{ route('nosotros') }}"class="{{ request()->routeIs('nosotros') ? 'active' : '' }}">Nosotros</a>
                </li>
                <li><a
                        href="{{ route('contactanos.index') }}"class="{{ request()->routeIs('contactanos.index') ? 'active' : '' }}">Contactanos</a>
                </li>
                @auth
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit">Salir</button>
                    </form>
                </li>
                @endauth
                @guest
                <li><a href="{{ route('login') }}">Ingresar</a></li>
                @endguest
            </ul>
        </nav>

    </header>