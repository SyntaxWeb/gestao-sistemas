<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar - Gestão de Sistemas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 15% 20%, #90cdf4 0%, transparent 32%),
                        radial-gradient(circle at 85% 10%, #f6ad55 0%, transparent 30%),
                        linear-gradient(135deg, #f8fafc 0%, #dbeafe 45%, #fef3c7 100%);
        }

        [data-bs-theme="dark"] body {
            background: radial-gradient(circle at 15% 20%, rgba(56, 189, 248, .25) 0%, transparent 32%),
                        radial-gradient(circle at 85% 10%, rgba(251, 191, 36, .20) 0%, transparent 30%),
                        linear-gradient(135deg, #0f172a 0%, #111827 45%, #1e293b 100%);
        }

        .login-card {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(255, 255, 255, .65);
            box-shadow: 0 20px 45px rgba(15, 23, 42, .16);
        }

        [data-bs-theme="dark"] .login-card {
            background: rgba(15, 23, 42, .72);
            border-color: rgba(148, 163, 184, .3);
            box-shadow: 0 20px 45px rgba(2, 6, 23, .55);
        }
    </style>
</head>
<body class="d-flex align-items-center py-5">
<button id="themeToggle" type="button" class="btn btn-sm btn-outline-secondary position-fixed top-0 end-0 m-3">Tema</button>

<main class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card login-card border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <p class="text-uppercase fw-semibold small mb-2 text-body-secondary">Painel seguro</p>
                    <h1 class="h3 fw-bold mb-4">Entrar na Gestão de Sistemas</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                    @endif

                    <form method="post" action="{{ route('login.attempt') }}" class="d-grid gap-3">
                        @csrf
                        <div>
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required autofocus>
                        </div>
                        <div>
                            <label class="form-label">Senha</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Lembrar sessão</label>
                        </div>
                        <button class="btn btn-primary btn-lg">Acessar painel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    (function () {
        const root = document.documentElement;
        const button = document.getElementById('themeToggle');
        const key = 'theme-preference';
        const savedTheme = localStorage.getItem(key);
        const preferred = savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

        root.setAttribute('data-bs-theme', preferred);
        button.textContent = preferred === 'dark' ? 'Light mode' : 'Dark mode';

        button.addEventListener('click', function () {
            const current = root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            localStorage.setItem(key, next);
            button.textContent = next === 'dark' ? 'Light mode' : 'Dark mode';
        });
    })();
</script>
</body>
</html>
