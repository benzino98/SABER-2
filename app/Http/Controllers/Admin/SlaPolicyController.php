<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrievanceCategory;
use App\Models\GrievanceSlaPolicy;
use App\Models\Mda;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SlaPolicyController extends Controller
{
    public function index(): View
    {
        return view('admin.sla-policies.index', [
            'policies' => GrievanceSlaPolicy::query()->with(['mda', 'category'])->orderBy('id', 'desc')->paginate(15),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'categories' => GrievanceCategory::active()->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mda_id' => ['nullable', 'exists:mdas,id'],
            'grievance_category_id' => ['nullable', 'exists:grievance_categories,id'],
            'target_value' => ['required', 'integer', 'min:1'],
            'target_unit' => ['required', 'in:hours,working_days,calendar_days'],
            'is_signed' => ['nullable', 'boolean'],
        ]);

        $policy = GrievanceSlaPolicy::create([
            'name' => $data['name'],
            'mda_id' => $data['mda_id'] ?? null,
            'grievance_category_id' => $data['grievance_category_id'] ?? null,
            'target_value' => $data['target_value'],
            'target_unit' => $data['target_unit'],
            'working_days' => [1, 2, 3, 4, 5],
            'pause_on_awaiting_complainant' => true,
            'is_signed' => (bool) ($data['is_signed'] ?? false),
            'is_active' => true,
        ]);

        $audit->log('sla_policy.created', $policy, null, ['name' => $policy->name]);

        return back()->with('status', 'SLA policy configured.');
    }
}
