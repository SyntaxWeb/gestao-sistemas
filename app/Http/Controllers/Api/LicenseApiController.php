<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Services\LicenseManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class LicenseApiController extends Controller
{
    public function __construct(private LicenseManager $licenseManager)
    {
    }

    public function create(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'max_activations' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $created = $this->licenseManager->create($data);

        return response()->json([
            'ok' => true,
            'id' => $created['license']->id,
            'token' => $created['token'],
        ], 201);
    }

    public function activate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'installation_id' => ['required', 'string', 'max:255'],
            'domain' => ['nullable', 'string', 'max:255'],
            'ip' => ['nullable', 'string', 'max:64'],
            'system_version' => ['nullable', 'string', 'max:64'],
        ]);

        try {
            $result = $this->licenseManager->activate(
                $data['token'],
                $data['installation_id'],
                [
                    'domain' => $data['domain'] ?? null,
                    'ip' => $data['ip'] ?? $request->ip(),
                    'system_version' => $data['system_version'] ?? null,
                ]
            );

            return response()->json($result);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 403);
        }
    }

    public function validateLicense(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'installation_id' => ['required', 'string', 'max:255'],
        ]);

        $result = $this->licenseManager->validateLicense($data['token'], $data['installation_id']);
        return response()->json($result, $result['ok'] ? 200 : 403);
    }

    public function revoke(Request $request): JsonResponse
    {
        $data = $request->validate(['id' => ['required', 'integer', 'exists:licenses,id']]);
        $license = License::findOrFail($data['id']);
        $this->licenseManager->revoke($license);
        return response()->json(['ok' => true]);
    }

    public function unrevoke(Request $request): JsonResponse
    {
        $data = $request->validate(['id' => ['required', 'integer', 'exists:licenses,id']]);
        $license = License::findOrFail($data['id']);
        $this->licenseManager->unrevoke($license);
        return response()->json(['ok' => true]);
    }

    public function reset(Request $request): JsonResponse
    {
        $data = $request->validate(['id' => ['required', 'integer', 'exists:licenses,id']]);
        $license = License::findOrFail($data['id']);
        $this->licenseManager->resetActivation($license);
        return response()->json(['ok' => true]);
    }
}
