<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rei do Achado') }}</title>

    <!-- Scripts and CSS -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark text-white border-end" id="sidebar-wrapper" style="width: 250px; min-height: 100vh;">
            <div class="sidebar-heading p-3 border-bottom text-center fw-bold fs-4">Rei do Achado</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Produtos</a>
                <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Categorias</a>
                <a href="{{ route('admin.offers.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Ofertas</a>
                <a href="{{ route('admin.publications.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Publicações</a>
                <a href="{{ route('admin.telegram.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Telegram</a>
                <a href="{{ route('admin.whatsapp.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">WhatsApp</a>
                <a href="{{ route('admin.ia.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">IA</a>
                <a href="{{ route('admin.settings.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Configurações</a>
                <a href="{{ route('admin.logs.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Logs</a>
                <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Usuários</a>
                <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action list-group-item-dark p-3 text-white bg-dark">Perfil</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="list-group-item list-group-item-action list-group-item-dark p-3 text-danger bg-dark w-100 text-start border-0">Sair</button>
                </form>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100 bg-light">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary" id="sidebarToggle">☰ Menu</button>
                    <div class="ms-auto fw-bold text-muted">
                        Olá, {{ Auth::user()->name ?? 'Usuário' }}
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
</body>
</html>
