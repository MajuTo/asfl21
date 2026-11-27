@php
    $route = Route::currentRouteName() ?? '';
    $isActive = fn (bool $cond) => $cond ? 'active' : '';
    $current = fn (bool $cond) => $cond ? 'aria-current=page' : '';

    $links = [
        ['route' => 'home',             'icon' => 'fa-home',               'label' => 'Accueil',      'active' => $route === 'home'],
        ['route' => 'notremetier',      'icon' => 'fa-user-md',            'label' => 'Notre Métier', 'active' => $route === 'notremetier'],
        ['route' => 'noustrouver',      'icon' => 'fa-map-marker',         'label' => 'Nous Trouver', 'active' => in_array($route, ['noustrouver', 'user.show'])],
        ['route' => 'link',             'icon' => 'fa-external-link-square', 'label' => 'Liens Utiles', 'active' => $route === 'link'],
        ['route' => 'calendrier.index', 'icon' => 'fa-calendar',           'label' => 'Calendrier',   'active' => Str::contains($route, 'calendrier')],
        ['route' => 'contact.index',    'icon' => 'fa-envelope',           'label' => 'Contact',      'active' => $route === 'contact.index'],
    ];

    $proActive = Str::contains($route, ['admin', 'message', 'user.edit', 'adresse']);
    $isAdmin = auth()->check() && in_array(auth()->user()->group_id, [2, 3]);
    $proLinks = auth()->check() ? array_filter([
        ['url' => route('message.index'), 'label' => 'Messages', 'icon' => 'fa-comments', 'active' => $route === 'message.index'],
        ['url' => route('user.edit', auth()->user()), 'label' => 'Mon Profil', 'icon' => 'fa-user', 'active' => $route === 'user.edit'],
        $isAdmin ? ['url' => route('admin.user.index'), 'label' => 'Admin', 'icon' => 'fa-cogs', 'active' => Str::startsWith($route, 'admin.')] : null,
    ]) : [];
@endphp
{{-- Bureau (≥ 992px) : navbar horizontale classique.
     Mobile/tablette : en-tête compact + menu dans un panneau latéral (offcanvas Bootstrap). --}}
<nav class="navbar navbar-expand-lg mb-3" id="main-nav" aria-label="Navigation principale">
    <div class="container-fluid px-0">
        <a href="{{ route('home') }}" class="brand-link d-flex align-items-center text-decoration-none">
            <img src="{{ asset('/assets/img/logo.png') }}" alt="" class="logo">
            <span class="navbar-brand text-center d-none d-lg-inline">Association des Sages Femmes Libérales <br> de Côte d'Or</span>
            <span class="navbar-brand brand-short d-lg-none">ASFL21</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu"
                aria-controls="menu" aria-label="Ouvrir le menu">
            <i class="fa fa-bars" aria-hidden="true"></i>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="menu" aria-labelledby="menu-title">
            <div class="offcanvas-header">
                <div class="offcanvas-title d-flex align-items-center gap-2" id="menu-title">
                    <img src="{{ asset('/assets/img/logo.png') }}" alt="" class="logo-small">
                    <span>Sages-Femmes Libérales<br>de Côte d'Or</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer le menu"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-end flex-grow-1">
                    @foreach($links as $link)
                        <li class="nav-item">
                            <a class="nav-link {{ $isActive($link['active']) }}" {{ $current($link['active']) }} href="{{ route($link['route']) }}">
                                <i class="fa {{ $link['icon'] }} fa-fw" aria-hidden="true"></i><span>{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @endforeach

                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ $isActive($route === 'login') }}" {{ $current($route === 'login') }} href="{{ route('login') }}">
                                <i class="fa fa-users fa-fw" aria-hidden="true"></i><span>Espace pro</span>
                            </a>
                        </li>
                    @else
                        {{-- Bureau : menu déroulant --}}
                        <li class="nav-item dropdown d-none d-lg-block" id="nav-membre">
                            <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                               class="nav-link dropdown-toggle {{ $isActive($proActive) }}">
                                <i class="fa fa-users fa-fw" aria-hidden="true"></i><span>Espace pro</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @foreach($proLinks as $link)
                                    <li><a class="dropdown-item {{ $isActive($link['active']) }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                                @endforeach
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                        {{-- Mobile : section dépliée dans le panneau --}}
                        <li class="nav-item d-lg-none nav-section">
                            <span class="nav-section-title"><i class="fa fa-users fa-fw" aria-hidden="true"></i>Espace pro</span>
                            <ul class="list-unstyled">
                                @foreach($proLinks as $link)
                                    <li>
                                        <a class="nav-link {{ $isActive($link['active']) }}" {{ $current($link['active']) }} href="{{ $link['url'] }}">
                                            <i class="fa {{ $link['icon'] }} fa-fw" aria-hidden="true"></i><span>{{ $link['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="nav-link w-100 text-start">
                                            <i class="fa fa-sign-out fa-fw" aria-hidden="true"></i><span>Déconnexion</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</nav>
