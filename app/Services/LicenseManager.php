<?php

namespace App\Services;

use App\Models\License;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LicenseManager
{
    public function create(array $data): array
    {
        $token = $this->generateToken();

        $license = License::create([
            'token_hash' => hash('sha256', $token),
            'token_last4' => substr($token, -4),
            'customer_name' => $data['customer_name'] ?? null,
            'customer_email' => $data['customer_email'] ?? null,
            'product_name' => $data['product_name'] ?? 'controle-estoque',
            'notes' => $data['notes'] ?? null,
            'status' => 'new',
            'max_activations' => max(1, (int) ($data['max_activations'] ?? 1)),
            'activations_count' => 0,
        ]);

        return [
            'license' => $license,
            'token' => $token,
        ];
    }

    public function activate(string $token, string $installationId, array $meta = []): array
    {
        return DB::transaction(function () use ($token, $installationId, $meta) {
            $license = $this->findByToken($token);
            if (!$license) {
                throw new RuntimeException('Token invalido.');
            }

            if ($license->status === 'revoked') {
                throw new RuntimeException('Licenca bloqueada.');
            }

            $sameInstallation = $license->installation_id && $license->installation_id === $installationId;
            if (!$sameInstallation && $license->activations_count >= $license->max_activations) {
                throw new RuntimeException('Limite de ativacoes atingido.');
            }

            if (!$sameInstallation) {
                $license->activations_count += 1;
            }

            $license->status = 'active';
            $license->installation_id = $installationId;
            $license->installation_meta = $meta;
            $license->activated_at = $license->activated_at ?: now();
            $license->save();

            return ['ok' => true, 'message' => 'Licenca ativada com sucesso.'];
        });
    }

    public function validateLicense(string $token, string $installationId): array
    {
        $license = $this->findByToken($token);
        if (!$license) {
            return ['ok' => false, 'message' => 'Token invalido.'];
        }

        if ($license->status === 'revoked') {
            return ['ok' => false, 'message' => 'Licenca bloqueada.'];
        }

        if ($license->status !== 'active') {
            return ['ok' => false, 'message' => 'Licenca nao ativada.'];
        }

        if ($license->installation_id !== $installationId) {
            return ['ok' => false, 'message' => 'Instalacao nao autorizada.'];
        }

        return ['ok' => true, 'message' => 'Licenca valida.'];
    }

    public function revoke(License $license): void
    {
        $license->update([
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);
    }

    public function unrevoke(License $license): void
    {
        $license->update([
            'status' => 'active',
            'revoked_at' => null,
        ]);
    }

    public function resetActivation(License $license): void
    {
        $license->update([
            'status' => 'new',
            'activations_count' => 0,
            'installation_id' => null,
            'installation_meta' => null,
            'activated_at' => null,
            'revoked_at' => null,
        ]);
    }

    public function findByToken(string $token): ?License
    {
        $hash = hash('sha256', trim($token));
        return License::query()->where('token_hash', $hash)->first();
    }

    private function generateToken(): string
    {
        return 'GST-' . strtoupper(bin2hex(random_bytes(4)))
            . '-' . strtoupper(bin2hex(random_bytes(4)))
            . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
