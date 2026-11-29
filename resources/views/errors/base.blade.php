{{--
    Shared layout for all error pages. Deliberately standalone (no x-layout, no auth,
    no database, no CDN) so it still renders when those are the thing that broke.
--}}
@php $hasExtra = trim($__env->yieldContent('extra')) !== ''; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('code') &middot; @yield('title') | G.S. SIA Realty</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#3a2412">

    <style>
        :root {
            --orange: #f28a2e;
            --orange-hover: #f7a04f;
            --ink: #3b2410;
            --muted: #6a5646;
            --bg: #f6f6f4;
            --line: #e8e6e1;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh;
            display: flex; flex-direction: column;
            background: var(--bg); color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.5;
        }
        main {
            flex: 1;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; padding: 2rem 1.25rem;
        }
        .logo { width: clamp(120px, 28vw, 180px); height: auto; margin: 0 0 1.25rem; }
        .code {
            margin: 0; font-weight: 800; line-height: 1; letter-spacing: -.03em;
            font-size: clamp(3.5rem, 15vw, 6.5rem); color: var(--orange);
        }
        h1 { margin: .5rem 0 .75rem; font-size: clamp(1.4rem, 4vw, 1.9rem); font-weight: 700; letter-spacing: -.01em; }
        .message { max-width: 32rem; margin: 0 0 1.75rem; color: var(--muted); line-height: 1.6; }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: center; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            min-height: 44px; padding: .65rem 1.4rem; border-radius: .5rem;
            font: inherit; font-weight: 700; text-decoration: none; cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-primary { background: var(--orange); color: var(--ink); border-color: var(--orange); }
        .btn-primary:hover { background: var(--orange-hover); border-color: var(--orange-hover); }
        .btn-outline { background: #fff; color: var(--ink); border-color: #d9d4cb; }
        .btn-outline:hover { border-color: var(--orange); }
        .btn[hidden] { display: none; }
        :focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }
        footer {
            padding: 1rem 1.25rem; text-align: center; font-size: .85rem;
            color: var(--muted); background: #fff; border-top: 1px solid var(--line);
        }
        footer a { color: #a34f08; font-weight: 600; }
    </style>
</head>
<body>
    <main>
        <img class="logo" src="{{ asset('gslogo.png') }}" alt="G.S. SIA Realty" width="180" height="180">

        <p class="code" aria-hidden="true">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p class="message">@yield('message')</p>

        <div class="actions">
            @yield('extra')
            <a class="btn {{ $hasExtra ? 'btn-outline' : 'btn-primary' }}" href="{{ url('/') }}">Back to home</a>
            <button type="button" class="btn btn-outline" id="backBtn" hidden>Go back</button>
        </div>
    </main>

    <footer>
        Need help? Call <a href="tel:+639434517110">0943 451 7110</a>
        or email <a href="mailto:gssiarealty@gmail.com">gssiarealty@gmail.com</a>
    </footer>

    <script>
        (function () {
            var b = document.getElementById('backBtn');
            if (b && window.history.length > 1) {
                b.hidden = false;
                b.addEventListener('click', function () { window.history.back(); });
            }
        })();
    </script>
</body>
</html>
