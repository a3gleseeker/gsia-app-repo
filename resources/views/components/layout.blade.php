@props(['fluid' => false])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'G.S. SIA Realty' }}</title>

    {{-- Favicons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#3a2412">

    {{-- Optional per-page tags (e.g. Open Graph) passed via <x-slot:head> --}}
    {{ $head ?? '' }}

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Yellowtail&display=swap">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ---------- G.S. SIA Realty theme (from the Facebook cover + logo) ---------- */
        :root {
            --gsia-amber:  #f2b04f;
            --gsia-orange: #f28a2e;
            --gsia-coral:  #e8805a;
            --gsia-cream:  #fde9cd;
            --gsia-gold:   #c9a227;
            --gsia-brown:  #3a2412;
            --gsia-ink:    #3b2410;

            --bs-primary: #f28a2e;
            --bs-primary-rgb: 242, 138, 46;
            --bs-link-color: #a34f08;
            --bs-link-color-rgb: 163, 79, 8;
            --bs-link-hover-color: #7d3c05;
            --bs-link-hover-color-rgb: 125, 60, 5;
            --bs-secondary-rgb: 106, 86, 70;
            --bs-secondary-color: #6a5646;
            --bs-body-color: #3b2a1a;
            --bs-body-color-rgb: 59, 42, 26;
            --bs-body-bg: #ffffff;
            --bs-body-bg-rgb: 255, 255, 255;
            --bs-tertiary-bg: #f6f6f4;
            --bs-tertiary-bg-rgb: 246, 246, 244;
            --bs-body-font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            font-weight: 700;
            letter-spacing: -.01em;
        }
        .gsia-script {
            font-family: 'Yellowtail', cursive;
            font-weight: 400;
            letter-spacing: .01em;
        }

        /* Buttons: dark text on orange keeps good contrast */
        .btn-primary {
            --bs-btn-color: #3b2410;
            --bs-btn-bg: #f28a2e;
            --bs-btn-border-color: #f28a2e;
            --bs-btn-hover-color: #3b2410;
            --bs-btn-hover-bg: #f7a04f;
            --bs-btn-hover-border-color: #f7a04f;
            --bs-btn-active-color: #3b2410;
            --bs-btn-active-bg: #e57c1e;
            --bs-btn-active-border-color: #e57c1e;
            --bs-btn-focus-shadow-rgb: 242, 138, 46;
            --bs-btn-disabled-color: #3b2410;
            --bs-btn-disabled-bg: #f28a2e;
            --bs-btn-disabled-border-color: #f28a2e;
            font-weight: 700;
        }
        .btn-outline-primary {
            --bs-btn-color: #a34f08;
            --bs-btn-border-color: #f28a2e;
            --bs-btn-hover-color: #3b2410;
            --bs-btn-hover-bg: #f28a2e;
            --bs-btn-hover-border-color: #f28a2e;
            --bs-btn-active-color: #3b2410;
            --bs-btn-active-bg: #e57c1e;
            --bs-btn-active-border-color: #e57c1e;
            --bs-btn-focus-shadow-rgb: 242, 138, 46;
        }
        .text-bg-primary { color: #3b2410 !important; background-color: #f28a2e !important; }
        .form-control:focus, .form-select:focus {
            border-color: #f7b26b;
            box-shadow: 0 0 0 .25rem rgba(242, 138, 46, .25);
        }
        .form-check-input:checked { background-color: #f28a2e; border-color: #f28a2e; }
        .pagination {
            --bs-pagination-color: #a34f08;
            --bs-pagination-hover-color: #7d3c05;
            --bs-pagination-focus-color: #7d3c05;
            --bs-pagination-focus-box-shadow: 0 0 0 .25rem rgba(242, 138, 46, .25);
            --bs-pagination-active-color: #3b2410;
            --bs-pagination-active-bg: #f28a2e;
            --bs-pagination-active-border-color: #f28a2e;
        }

        /* Navbar */
        .gsia-nav { background: var(--gsia-brown); border-bottom: 3px solid var(--gsia-gold); }
        .gsia-nav .navbar-brand { display: flex; align-items: center; gap: .6rem; color: var(--gsia-cream); }
        .gsia-nav .navbar-brand img { height: 44px; width: auto; }
        .gsia-nav .brand-name { font-weight: 700; font-size: 1.15rem; line-height: 1.1; letter-spacing: -.01em; }
        .gsia-nav .nav-link { color: rgba(253, 233, 205, .82); display: flex; align-items: center; min-height: 44px; }
        .gsia-nav .btn { min-height: 44px; display: inline-flex; align-items: center; justify-content: center; }
        .gsia-nav .nav-link:hover,
        .gsia-nav .nav-link.active { color: #fff; }
        .gsia-nav .nav-link.active { box-shadow: inset 0 -2px 0 var(--gsia-orange); }
        @media (max-width: 991.98px) {
            .gsia-nav .nav-link.active { box-shadow: none; background: rgba(255, 255, 255, .1); border-radius: .375rem; }
        }

        /* Footer */
        .gsia-footer { background: var(--gsia-brown); color: rgba(253, 233, 205, .75); border-top: 3px solid var(--gsia-gold); }
        .gsia-footer a { color: var(--gsia-amber); text-decoration: none; }
        .gsia-footer a:hover { color: #fff; text-decoration: underline; }
        .gsia-footer a:focus-visible { outline: 2px solid var(--gsia-amber); outline-offset: 3px; border-radius: 2px; }
        .gsia-footer .verse { font-size: .95rem; line-height: 1.6; color: var(--gsia-cream); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <nav class="navbar navbar-expand-lg navbar-dark gsia-nav sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('favicon-32x32.png') }}" alt="" width="44" height="44">
                <span class="brand-name">G.S. SIA Realty</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!--
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/">Submit Documents</a>
                    </li>
                    -->

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('list_property*') ? 'active' : '' }}" href="/list_property">List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('adminindex*') ? 'active' : '' }}" href="/admin">Panel</a>
                        </li>
                        @can('level-2')
                            <!--
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('register*') ? 'active' : '' }}" href="/register">New Employee</a>
                            </li-->
                        @endcan
                    @endauth
                </ul>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-2 w-100 w-lg-auto"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <!--span class="badge text-bg-primary">{{ auth()->user()->level }}</span-->
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-primary btn-sm px-3" href="/login">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @if ($fluid)
            {{ $slot }}
        @else
            <div class="container py-4">
                {{ $slot }}
            </div>
        @endif
    </main>

    <footer class="gsia-footer py-4 mt-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 text-center text-lg-start">
                    <div class="gsia-script fs-2 text-white mb-1">Bridging the gap</div>
                    <p class="verse mb-0">
                        For of him, and through him, and to him, are all things: to whom be glory for ever. &mdash; Romans 11:36
                    </p>
                </div>
                <div class="col-lg-6 small text-center text-lg-end">
                    <div><i class="bi bi-telephone me-1" aria-hidden="true"></i><a href="tel:+639434517110">0943 451 7110</a></div>
                    <div><i class="bi bi-envelope me-1" aria-hidden="true"></i><a href="mailto:gssiarealty@gmail.com">gssiarealty@gmail.com</a></div>
                    <div class="mt-1">PRC License #0010629</div>
                </div>
            </div>
            <hr class="my-3 border-secondary-subtle opacity-25">
            <div class="small text-center text-sm-start">
                &copy; {{ date('Y') }} G.S. SIA Realty. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>