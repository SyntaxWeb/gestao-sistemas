<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Services\LicenseManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LicenseController extends Controller
{
    public function __construct(private LicenseManager $licenseManager)
    {
    }

    public function index(): View
    {
        $licenses = License::query()->latest('id')->paginate(20);
        return view('licenses.index', compact('licenses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'max_activations' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $created = $this->licenseManager->create($data);

        return redirect()->route('licenses.index')
            ->with('success', 'Licenca criada com sucesso.')
            ->with('generated_token', $created['token']);
    }

    public function action(Request $request, License $license): RedirectResponse
    {
        $action = (string) $request->input('action');

        if ($action === 'revoke') {
            $this->licenseManager->revoke($license);
            return redirect()->route('licenses.index')->with('success', 'Licenca bloqueada.');
        }

        if ($action === 'unrevoke') {
            $this->licenseManager->unrevoke($license);
            return redirect()->route('licenses.index')->with('success', 'Licenca reativada.');
        }

        if ($action === 'reset') {
            $this->licenseManager->resetActivation($license);
            return redirect()->route('licenses.index')->with('success', 'Ativacao resetada.');
        }

        return redirect()->route('licenses.index')->with('error', 'Acao invalida.');
    }
}
