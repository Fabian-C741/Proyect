<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <a href="{{ route('home') }}" class="logo">
                    <span class="logo-icon">🛍️</span>
                    <span class="logo-text">Admin</span>
                </a>
            </div>

            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="nav-icon">📦</span> Productos
                </a>
                <a href="{{ route('admin.categories.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="nav-icon">📁</span> Categorías
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span class="nav-icon">📝</span> Pedidos
                </a>
                <a href="{{ route('admin.shipping.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                    <span class="nav-icon">🚚</span> Envíos
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="{{ route('home') }}" class="admin-nav-link">
                    <span class="nav-icon">🏠</span> Volver a la Tienda
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link text-danger">
                        <span class="nav-icon">🚪</span> Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1 class="admin-page-title">@yield('title')</h1>
                <div class="admin-user-chip">
                    <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>Administrador</span>
                    </div>
                </div>
            </header>

            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        <span>✓</span> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <span>✕</span> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>

<style>
    .admin-sidebar {
        background: linear-gradient(180deg, #0b1f45, #0f2a5c);
        display: flex;
        flex-direction: column;
    }

    .admin-logo {
        padding: 2rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .admin-nav {
        flex: 1;
        padding: 1.5rem;
    }

    .admin-nav-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        color: #94a3b8;
        border-radius: 0.625rem;
        margin-bottom: 0.5rem;
        font-weight: 500;
        transition: background-color 0.2s ease, color 0.2s ease;
        text-align: left;
        width: 100%;
        font-family: inherit;
        font-size: 0.9375rem;
        cursor: pointer;
    }

    .admin-nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08);
        color: white;
    }

    .admin-nav-link.active {
        background-color: rgba(255, 255, 255, 0.12);
        color: white;
        box-shadow: inset 3px 0 0 var(--accent);
    }

    .nav-icon {
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .admin-sidebar-footer {
        padding: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .admin-page-title {
        font-size: 1.875rem;
        margin-bottom: 0;
    }

    .admin-user-chip {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 9999px;
        padding: 0.375rem 1rem 0.375rem 0.375rem;
        box-shadow: var(--shadow-sm);
    }

    .admin-avatar {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 9999px;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9375rem;
    }

    .admin-user-chip div {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .admin-user-chip strong {
        font-size: 0.875rem;
    }

    .admin-user-chip span {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
</style>