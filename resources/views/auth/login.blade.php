<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · MBL Logistics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/demo/EasyAdmin/assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
<div class="auth-layout">
    <div class="auth-container">
        <a class="auth-logo" href="{{ route('login') }}">
            <i class="bi bi-box-seam brand-icon"></i>
            <span>MBL Logistics</span>
        </a>

        <section class="auth-card">
            <div class="auth-card-header">
                <h1 class="auth-title">Welcome back</h1>
                <p class="auth-subtitle">Sign in to manage shipments and billing.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert auth-alert-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Work email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" autocomplete="username" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <input class="form-control" id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>

                <div class="form-check">
                    <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in</label>
                </div>

                <button class="btn btn-primary btn-block" type="submit">Sign in <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <p class="auth-footer-text"><i class="bi bi-shield-lock me-1"></i> Secure, role-based access to your operations.</p>
        </section>

        <footer class="footer-centered">
            <div class="footer-copyright">© {{ now()->year }} <a href="{{ route('login') }}">MBL Logistics</a></div>
            <div class="credits">Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a></div>
        </footer>
    </div>
</div>
<script src="{{ asset('easyadmin/content/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('easyadmin/content/demo/EasyAdmin/assets/js/theme.js') }}"></script>
<script src="{{ asset('easyadmin/content/demo/EasyAdmin/assets/js/main.js') }}"></script>
<script>
    const passwordField = document.getElementById('password');
    const passwordToggle = document.querySelector('[data-toggle-password]');

    passwordToggle.addEventListener('click', () => {
        const showPassword = passwordField.type === 'password';
        passwordField.type = showPassword ? 'text' : 'password';
        passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        passwordToggle.innerHTML = `<i class="bi bi-eye${showPassword ? '-slash' : ''}"></i>`;
    });
</script>
</body>
</html>
