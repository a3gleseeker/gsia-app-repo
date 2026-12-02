<x-layout>
    <x-slot:title>
        Sign In | G.S. SIA Realty
    </x-slot:title>

    <x-slot:head>
        <meta name="robots" content="noindex">
    </x-slot:head>

    <style>
        .login-logo { width: clamp(96px, 30vw, 132px); height: auto; }
        .login-card .form-control,
        .login-card .btn { min-height: 48px; }
        .login-card .form-floating > .form-control { min-height: 58px; }
        .login-card .toggle-password { min-width: 52px; }
    </style>

    <div class="row justify-content-center py-2 py-md-4">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="card login-card border shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <img src="{{ asset('gslogo.png') }}" alt="G.S. SIA Realty"
                             class="login-logo mb-3" width="132" height="132">
                        <h1 class="h4 mb-1">Welcome back</h1>
                        <p class="text-secondary small mb-0">Sign in to continue</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-start gap-2 border-0" role="alert">
                            <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <form method="POST" action="/login" id="loginForm">
                        @csrf

                        <div class="form-floating mb-3">
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @if ($errors->any()) is-invalid @endif"
                                   placeholder="Username" required
                                   autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false">
                            <label for="name">Username</label>
                        </div>

                        <div class="input-group mb-4">
                            <div class="form-floating flex-grow-1">
                                <input type="password" id="password" name="password"
                                       class="form-control @if ($errors->any()) is-invalid @endif"
                                       placeholder="Password" required autocomplete="current-password">
                                <label for="password">Password</label>
                            </div>
                            <button type="button" class="btn btn-outline-secondary toggle-password"
                                    id="togglePassword" aria-label="Show password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                            <span>Sign in</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var form   = document.getElementById('loginForm');
            var pwd    = document.getElementById('password');
            var toggle = document.getElementById('togglePassword');
            var btn    = document.getElementById('loginBtn');

            // Focus the username on desktop only (on phones it would pop the keyboard open)
            if (window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
                document.getElementById('name').focus();
            }

            toggle.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                toggle.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });

            form.addEventListener('submit', function () {
                if (!form.checkValidity()) return;
                btn.disabled = true;
                btn.querySelector('span').textContent = 'Signing in…';
            });
        })();
    </script>
</x-layout>