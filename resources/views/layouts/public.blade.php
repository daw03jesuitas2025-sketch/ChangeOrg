@php use Illuminate\Support\Facades\Auth; @endphp
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change.org</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/estilos.css') }}">
</head>
<body>
    <!--Header-->
    <header>
        <nav class="navbar navbar-expand-lg bg-white">
            <div class="container d-flex align-items-center">

                <!-- LOGO -->
                <a class="navbar-brand fw-bold"
                   href="{{ route('home') }}"
                   style="color:#d93025; font-size:1.55rem; margin-right:28px;">
                    change.org
                </a>

                <div class="collapse navbar-collapse" id="navBarReal">

                    <!-- MENU IZQUIERDO -->
                    <ul class="navbar-nav align-items-center gap-4">

                        <li class="nav-item">
                            <a class="nav-link fw-semibold"
                               href="{{ route('petitions.index') }}"
                               style="font-size:0.95rem; color:#222;">
                                Todas peticiones
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-semibold"
                               href="{{ auth()->check() ? route('petitions.mine') : route('login') }}"
                               style="font-size:0.95rem; color:#222;">
                                Mis peticiones
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-semibold"
                               href="{{ auth()->check() ? route('petition.signedpetitions') : route('login') }}"
                               style="font-size:0.95rem; color:#222;">
                                Mis peticiones firmadas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-semibold"
                               href="{{ auth()->check() ? route('petitions.create') : route('login') }}"
                               style="font-size:0.95rem; color:#222;">
                                Iniciar una petición
                            </a>
                        </li>

                    </ul>

                    <div class="flex-grow-1"></div>

                    <!-- MENU DERECHO -->
                    <ul class="navbar-nav ml-auto">

                        @auth
                            <!-- USER LOGGED IN -->
                            <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">

                                <!-- BOTÓN DEL DROPDOWN (CÍRCULO CON INICIAL) -->
                                <a class="nav-link dropdown-toggle d-flex align-items-center"
                                   id="UserDropdown"
                                   href="#"
                                   data-bs-toggle="dropdown"
                                   aria-expanded="false">

                                    <div style="
                width: 38px;
                height: 38px;
                background-color: #d93025;
                color: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                font-size: 1.2rem;
            ">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>

                                </a>

                                <!-- MENU DEL DROPDOWN -->
                                <div class="dropdown-menu dropdown-menu-right navbar-dropdown position-absolute z-3"
                                     aria-labelledby="UserDropdown">

                                    <div class="dropdown-header text-center">
                                        <p class="mb-1 mt-3 font-weight-semibold">{{ Auth::user()->name }}</p>
                                        <p class="font-weight-light text-muted mb-0">{{ Auth::user()->email }}</p>
                                    </div>

                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        My profile
                                    </a>

                                    <a class="dropdown-item"
                                       href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Log out
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>

                                </div>

                            </li>

                        @else
                            <!-- USER NOT LOGGED -->
                            <li class="nav-item">
                                <a href="{{ route('register') }}"
                                   class="btn btn-outline-dark fw-semibold px-3 py-1"
                                   style="font-size:0.93rem; border-radius:8px;">
                                    Register
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fw-semibold"
                                   href="{{ route('login') }}"
                                   style="font-size:0.95rem; color:#222;">
                                    Login
                                </a>
                            </li>
                        @endauth

                    </ul>

                </div>
            </div>
        </nav>
    </header>

    @yield('content')

    <footer class="py-5" style="background:white; border-top:1px solid #e5e5e5;">
        <div class="container">

            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold mb-3">Acerca de</h6>
                    <ul class="list-unstyled" style="line-height:2;">
                        <li><a href="#" class="text-dark text-decoration-none">Sobre Change.org</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Impacto</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Empleo</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Equipo</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold mb-3">Comunidad</h6>
                    <ul class="list-unstyled" style="line-height:2;">
                        <li><a href="#" class="text-dark text-decoration-none">Prensa</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Normas de la Comunidad</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold mb-3">Ayuda</h6>
                    <ul class="list-unstyled" style="line-height:2;">
                        <li><a href="#" class="text-dark text-decoration-none">Ayuda</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Guías</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Privacidad</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Términos</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="fw-bold mb-3">Redes sociales</h6>
                    <ul class="list-unstyled" style="line-height:2;">
                        <li><a href="#" class="text-dark text-decoration-none">X</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Facebook</a></li>
                        <li><a href="#" class="text-dark text-decoration-none">Instagram</a></li>
                    </ul>
                </div>
            </div>

            <hr>

            <div class="row align-items-center pt-3">
                <div class="col-md-8">
                    <small class="text-muted">
                        © 2025, Change.org, PBC
                    </small>
                </div>
            </div>

        </div>
    </footer>
</body>

</html>
