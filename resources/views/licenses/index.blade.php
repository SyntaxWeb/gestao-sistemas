<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestao de Sistemas - Licencas</title>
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

        .glass-card {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(255, 255, 255, .65);
            box-shadow: 0 20px 45px rgba(15, 23, 42, .16);
        }

        [data-bs-theme="dark"] .glass-card {
            background: rgba(15, 23, 42, .72);
            border-color: rgba(148, 163, 184, .3);
            box-shadow: 0 20px 45px rgba(2, 6, 23, .55);
        }
    </style>
</head>
<body>
<button id="themeToggle" type="button" class="btn btn-sm btn-outline-secondary position-fixed top-0 end-0 m-3">Tema</button>

<div class="container py-4 py-lg-5">
    <div class="glass-card rounded-4 p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="text-uppercase fw-semibold small mb-1 text-body-secondary">Painel</p>
                <h1 class="h3 mb-0">Gestao de Sistemas - Licencas</h1>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger">Sair</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('generated_token'))
        <div class="alert alert-warning">
            <strong>Token gerado (copie agora):</strong>
            <code class="d-block mt-2 p-2 bg-dark text-white rounded">{{ session('generated_token') }}</code>
        </div>
    @endif

    <div class="card glass-card border-0 mb-4">
        <div class="card-header">Nova licenca</div>
        <div class="card-body">
            <form method="post" action="{{ route('licenses.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">Cliente</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Produto</label>
                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name', 'controle-estoque') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Max. ativacoes</label>
                    <input type="number" name="max_activations" min="1" class="form-control" value="{{ old('max_activations', 1) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Observacoes</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Gerar token</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card glass-card border-0">
        <div class="card-header">Licencas</div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Produto</th>
                    <th>Status</th>
                    <th>Ativacoes</th>
                    <th>Instalacao</th>
                    <th>Token</th>
                    <th>Acoes</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($licenses as $license)
                    <tr>
                        <td>{{ $license->id }}</td>
                        <td>{{ $license->customer_name ?: '-' }}</td>
                        <td>{{ $license->product_name ?: '-' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $license->status === 'active' ? 'success' : ($license->status === 'revoked' ? 'danger' : 'secondary') }}">
                                {{ $license->status }}
                            </span>
                        </td>
                        <td>{{ $license->activations_count }} / {{ $license->max_activations }}</td>
                        <td>{{ $license->installation_id ?: '-' }}</td>
                        <td>****{{ $license->token_last4 }}</td>
                        <td class="d-flex gap-1">
                            <form method="post" action="{{ route('licenses.action', $license) }}">
                                @csrf
                                <input type="hidden" name="action" value="revoke">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Bloquear</button>
                            </form>
                            <form method="post" action="{{ route('licenses.action', $license) }}">
                                @csrf
                                <input type="hidden" name="action" value="unrevoke">
                                <button class="btn btn-sm btn-outline-success" type="submit">Reativar</button>
                            </form>
                            <form method="post" action="{{ route('licenses.action', $license) }}">
                                @csrf
                                <input type="hidden" name="action" value="reset">
                                <button class="btn btn-sm btn-outline-warning" type="submit">Resetar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Nenhuma licenca cadastrada.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $licenses->links() }}
        </div>
    </div>
</div>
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
