# Gestao de Sistemas (Laravel)

Sistema para gerenciamento e validacao de tokens/licencas dos sistemas vendidos.

## Stack
- Laravel 12
- SQLite (padrao local)

## Como rodar
1. `cp .env.example .env` (se necessario)
2. `php artisan key:generate`
3. `php artisan migrate`
4. `php artisan serve --host=0.0.0.0 --port=8081`
5. Painel: `http://localhost:8081/licenses`

## Fluxo de licenca
- Criar licenca: gera token unico e armazena hash no banco.
- Ativar licenca: vincula token a `installation_id`.
- Validar licenca: confere token, status e instalacao vinculada.
- Bloquear/Reativar/Resetar: via painel ou API.

## Endpoints API
- `POST /api/licenses`
- `POST /api/licenses/activate`
- `POST /api/licenses/validate`
- `POST /api/licenses/revoke`
- `POST /api/licenses/unrevoke`
- `POST /api/licenses/reset`

### Exemplo ativacao
```bash
curl -X POST http://localhost:8081/api/licenses/activate \
  -H 'Content-Type: application/json' \
  -d '{
    "token": "GST-XXXX-XXXX-XXXX",
    "installation_id": "cliente-a-prod-01",
    "domain": "cliente.exemplo.com"
  }'
```

## Observacoes
- O token completo e exibido apenas no momento da criacao.
- A listagem mostra apenas os 4 ultimos caracteres do token.
