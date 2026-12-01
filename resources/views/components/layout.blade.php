<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'RITUAL — Cosmetica Natural' }}</title>
    <link rel="stylesheet" href="{{ url('css/app.css') }}">
</head>
<body>

    <header class="site-header">
        <nav class="navbar container">
            <a href="{{ route('home') }}" class="brand-logo">RITUAL</a>
            <ul class="nav-links">
            <ul class="nav-item"><x-nav-link route="boxes.index">Box</x-nav-link></ul>
            <ul class="nav-item"><x-nav-link route="posts.index">Blog</x-nav-link></ul>

            @auth
                <ul class="nav-item"><x-nav-link route="admin.posts.index">Admin</x-nav-link></ul>
                <ul class="nav-item">
                    <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer; font: inherit; color: inherit;">
                            {{ auth()->user()->email }} (Cerrar sesión)
                        </button>
                    </form>
                </ul>
            @endauth

            @guest
                <ul class="nav-item"><x-nav-link route="auth.login">Iniciar sesión</x-nav-link></ul>
            @endguest
        </ul>

        
        </nav>
    </header>

    <main class="container">
    @if (session()->has('feedback.message'))
        <div class="card-ritual" style="border-color: var(--color-sage); margin-top: 1.5rem; padding: 1rem 1.5rem;">
            <p style="margin: 0; color: var(--color-sage-light);">✦ {{ session('feedback.message') }}</p>
        </div>
    @endif

    {{ $slot }}
</main>

    <footer class="site-footer">
        <div class="container">
            <p>© 2026 RITUAL — Cuidado Natural</p>
        </div>
    </footer>

</body>
</html>