<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tienda Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-icon">🛍️</span>
                <span class="logo-text">TiendaOnline</span>
            </a>

            <nav class="nav-menu">
                <a href="{{ route('home') }}"
                    class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a>
                <a href="{{ route('shop.index') }}"
                    class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">Tienda</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('cart.index') }}" class="cart-btn">
                    <span class="cart-icon">🛒</span>
                    @php
                        $cartCount = 0;
                        if (auth()->check()) {
                            $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                        } else {
                            $cart = \App\Models\Cart::where('session_id', session()->getId())->first();
                        }
                        if ($cart) {
                            $cartCount = $cart->items->sum('quantity');
                        }
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Ingresar</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @else
                    <div class="dropdown">
                        <button class="dropdown-toggle">
                            {{ auth()->user()->name }}
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="dropdown-menu">
                            <a href="{{ route('orders.index') }}" class="dropdown-item">Mis Pedidos</a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item">Panel Admin</a>
                            @endif
                            <hr class="dropdown-divider">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>

            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">☰</button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="{{ route('home') }}" class="mobile-nav-link">Inicio</a>
            <a href="{{ route('shop.index') }}" class="mobile-nav-link">Tienda</a>
            <a href="{{ route('cart.index') }}" class="mobile-nav-link">Carrito</a>
            @guest
                <a href="{{ route('login') }}" class="mobile-nav-link">Ingresar</a>
                <a href="{{ route('register') }}" class="mobile-nav-link">Registrarse</a>
            @else
                <a href="{{ route('orders.index') }}" class="mobile-nav-link">Mis Pedidos</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link">Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="mobile-nav-link text-danger">Cerrar Sesión</button>
                </form>
            @endguest
        </div>
    </header>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">
            <span>✓</span> {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span>✕</span> {{ session('error') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">
            <span>ℹ</span> {{ session('info') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3 class="footer-title">TiendaOnline</h3>
                    <p class="footer-text">Tu tienda de confianza con los mejores productos y precios.</p>
                </div>
                <div class="footer-section">
                    <h4 class="footer-subtitle">Enlaces</h4>
                    <a href="{{ route('home') }}" class="footer-link">Inicio</a>
                    <a href="{{ route('shop.index') }}" class="footer-link">Tienda</a>
                </div>
                <div class="footer-section">
                    <h4 class="footer-subtitle">Mi Cuenta</h4>
                    <a href="{{ route('cart.index') }}" class="footer-link">Carrito</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="footer-link">Mis Pedidos</a>
                    @endauth
                </div>
                <div class="footer-section">
                    <h4 class="footer-subtitle">Contacto</h4>
                    <p class="footer-text">📧 info@tiendaonline.com</p>
                    <p class="footer-text">📞 +54 11 1234-5678</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} TiendaOnline. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('active');
        }

        // Dropdown functionality
        document.querySelectorAll('.dropdown-toggle').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                this.closest('.dropdown').classList.toggle('active');
            });
        });

        document.addEventListener('click', function () {
            document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
        });

        // Auto-hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>

</html>