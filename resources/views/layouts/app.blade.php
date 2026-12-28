<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio Muhammad Naufal Malikulmulki, Web Developer.">
    <title>@yield('title', 'My Portfolio')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        /* Cegah class .collapse milik Tailwind menyembunyikan menu */
        .navbar-collapse.collapse,
        .navbar-collapse.collapsing { visibility: visible !important; }

        footer { border-top: 1px solid rgba(255,255,255,.08); }

        @media (max-width: 991.98px) {
            .navbar { background: rgba(10,12,22,.96); backdrop-filter: blur(10px); padding-block: 12px; }
            .navbar > .container { padding-inline: 20px; }
            .navbar-nav { margin-top: 12px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,.1); }
            .navbar-nav .nav-link { padding: 12px 4px; margin: 0; }
            .navbar-nav .nav-link.active { color: #8b5cf6 !important; font-weight: 600; }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">My<span>Portfolio</span></a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @foreach (['home' => 'Home', 'about' => 'About Me', 'contact' => 'Contact'] as $route => $label)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}"
                               href="{{ route($route) }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 text-center">
        <div class="container">
            <p class="mb-0">© {{ date('Y') }} My Portfolio. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>