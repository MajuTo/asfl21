<!DOCTYPE html>
<html lang="fr">
    <head>
        @include('includes.head')
        @yield('css')
    </head>
    {{-- Layout "sticky footer" : la colonne flex occupe toute la hauteur de l'écran,
         <main> prend la place restante, le footer reste donc en bas sans calcul JS. --}}
    <body class="d-flex flex-column min-vh-100">
        <header class="container" id="nav-container">
            @include('includes.nav')
        </header>

        <main class="container flex-grow-1" id="content-container">
            @include('includes.alert')
            @yield('content')
        </main>

        <div class="container" id="footer-container">
            @include('includes.footer')
        </div>

        @include('includes.scripts')
        @yield('script')
    </body>
</html>
