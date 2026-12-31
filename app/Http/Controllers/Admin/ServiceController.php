<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\ContentReview;
use App\Models\Mda;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->with(['category', 'leadMda', 'owner'])
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->input('q'), fn ($q, $term) => $q->where('title', 'like', '%'.$term.'%'))
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('admin.services.form', [
            'service' => new Service(),
            'categories' => ServiceCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreServiceRequest $request, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('create', Service::class);

        $service = DB::transaction(function () use ($request, $audit) {
            $data = $request->validated();
            $slug = Str::slug($data['title']);
            if (Service::where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(4));
            }

            $service = Service::create([
                'service_category_id' => $data['service_category_id'],
                'lead_mda_id' => $data['lead_mda_id'],
                'owner_user_id' => $request->user()->id,
                'title' => $data['title'],
                'slug' => $slug,
                'summary' => $data['summary'],
                'eligibility' => $data['eligibility'] ?? null,
                'payment_method' => $data['payment_method'] ?? null,
                'payment_location' => $data['payment_location'] ?? null,
                'online_application_url' => $data['online_application_url'] ?? null,
                'office_address' => $data['office_address'] ?? null,
                'contact_phone' => $data['contact_phone'] ?? null,
                'contact_email' => $data['contact_email'] ?? null,
                'opening_hours' => $data['opening_hours'] ?? null,
                'dli_tag' => $data['dli_tag'] ?? null,
                'effective_date' => $data['effective_date'] ?? null,
                'review_date' => $data['review_date'] ?? null,
                'status' => ContentStatus::Draft->value,
                'version' => 1,
            ]);

            $this->syncRelatedItems($service, $data);
            $audit->log('service.created', $service, null, ['title' => $service->title]);

            return $service;
        });

        return redirect()->route('admin.services.edit', $service)->with('status', 'Service draft created.');
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);
        $service->load(['steps', 'requirements', 'fees', 'sla']);

        return view('admin.services.form', [
            'service' => $service,
            'categories' => ServiceCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreServiceRequest $request, Service $service, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $service);

        DB::transaction(function () use ($request, $service, $audit) {
            $data = $request->validated();
            $before = ['title' => $service->title, 'status' => $service->status?->value];

            $service->update([
                'service_category_id' => $data['service_category_id'],
                'lead_mda_id' => $data['lead_mda_id'],
                'title' => $data['title'],
                'summary' => $data['summary'],
                'eligibility' => $data['eligibility'] ?? null,
                'payment_method' => $data['payment_method'] ?? null,
                'payment_location' => $data['payment_location'] ?? null,
                'online_application_url' => $data['online_application_url'] ?? null,
                'office_address' => $data['office_address'] ?? null,
                'contact_phone' => $data['contact_phone'] ?? null,
                'contact_email' => $data['contact_email'] ?? null,
                'opening_hours' => $data['opening_hours'] ?? null,
                'dli_tag' => $data['dli_tag'] ?? null,
                'effective_date' => $data['effective_date'] ?? null,
                'review_date' => $data['review_date'] ?? null,
            ]);

            $this->syncRelatedItems($service, $data);
            $audit->log('service.updated', $service, $before, ['title' => $service->title]);
        });

        return redirect()->route('admin.services.edit', $service)->with('status', 'Service updated.');
    }

    public function submitForReview(Request $request, Service $service, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $service);

        $service->update(['status' => ContentStatus::SubmittedForReview->value]);
        ContentReview::create([
            'reviewable_type' => $service->getMorphClass(),
            'reviewable_id' => $service->id,
            'reviewer_id' => $request->user()->id,
            'decision' => 'submitted',
        ]);
        $audit->log('service.submitted_for_review', $service);

        return back()->with('status', 'Service submitted for editorial review.');
    }

    public function publish(Request $request, Service $service, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('publish', $service);

        $service->update([
            'status' => ContentStatus::Published->value,
            'approved_by' => $request->user()->id,
            'published_at' => now(),
        ]);

        ContentReview::create([
            'reviewable_type' => $service->getMorphClass(),
            'reviewable_id' => $service->id,
            'reviewer_id' => $request->user()->id,
            'decision' => 'published',
            'comment' => $request->input('comment'),
        ]);

        $audit->log('service.published', $service);

        return back()->with('status', 'Service approved and published.');
    }

    public function archive(Request $request, Service $service, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('publish', $service);

        $service->update(['status' => ContentStatus::Archived->value]);
        $audit->log('service.archived', $service);

        return back()->with('status', 'Service archived.');
    }

    private function syncRelatedItems(Service $service, array $data): void
    {
        if (array_key_exists('steps', $data)) {
            $service->steps()->delete();
            foreach (array_values($data['steps'] ?? []) as $index => $step) {
                if (! empty($step['title'])) {
                    $service->steps()->create([
                        'step_number' => $index + 1,
                        'title' => $step['title'],
                        'description' => $step['description'] ?? null,
                    ]);
                }
            }
        }

        if (array_key_exists('requirements', $data)) {
            $service->requirements()->delete();
            foreach (array_values($data['requirements'] ?? []) as $index => $req) {
                if (! empty($req['name'])) {
                    $service->requirements()->create([
                        'name' => $req['name'],
                        'is_mandatory' => (bool) ($req['is_mandatory'] ?? true),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }

        if (array_key_exists('fees', $data)) {
            $service->fees()->delete();
            foreach ($data['fees'] ?? [] as $fee) {
                if (! empty($fee['name'])) {
                    $service->fees()->create([
                        'name' => $fee['name'],
                        'amount' => $fee['amount'] ?? null,
                        'currency' => 'NGN',
                        'unit' => $fee['unit'] ?? null,
                        'payment_channel' => $fee['payment_channel'] ?? null,
                        'is_active' => true,
                    ]);
                }
            }
        }

        if (! empty($data['turnaround_value'])) {
            $service->sla()->updateOrCreate(
                ['service_id' => $service->id],
                [
                    'turnaround_value' => $data['turnaround_value'],
                    'turnaround_unit' => $data['turnaround_unit'] ?? 'working_days',
                    'is_signed' => (bool) ($data['sla_is_signed'] ?? false),
                ]
            );
        }
    }
}
