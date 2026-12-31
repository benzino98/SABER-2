<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mda;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MdaController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Mda::class);
        $mdas = Mda::query()->withCount('users')->orderBy('name')->paginate(20);

        return view('admin.mdas.index', compact('mdas'));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('create', Mda::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'acronym' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_grm_operational' => ['nullable', 'boolean'],
        ]);

        $mda = Mda::create(array_merge($data, [
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'is_active' => true,
            'is_grm_operational' => (bool) ($data['is_grm_operational'] ?? false),
        ]));

        $audit->log('mda.created', $mda, null, ['name' => $mda->name]);

        return back()->with('status', 'MDA configured.');
    }
}
