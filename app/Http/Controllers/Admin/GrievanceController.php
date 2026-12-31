<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Grievances\ManageGrievanceAction;
use App\Enums\GrievanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Grievance;
use App\Models\GrievanceAttachment;
use App\Models\Mda;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GrievanceController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Grievance::class);
        $user = $request->user();

        $grievances = Grievance::query()
            ->visibleToUser($user)
            ->with(['category', 'leadMda', 'assignedOfficer'])
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->input('mda'), fn ($q, $mdaId) => $q->where('lead_mda_id', $mdaId))
            ->when($request->boolean('untriaged'), fn ($q) => $q->whereNull('lead_mda_id'))
            ->when($request->boolean('overdue'), function ($q) {
                $q->whereNotNull('due_at')
                    ->whereNull('addressed_at')
                    ->whereNotIn('status', [GrievanceStatus::Closed->value, GrievanceStatus::Rejected->value])
                    ->where('due_at', '<', now());
            })
            ->when($request->input('q'), function ($q, $term) {
                $q->where('reference_number', 'like', '%'.strtoupper(trim($term)).'%');
            })
            ->orderByDesc('received_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.grievances.index', [
            'grievances' => $grievances,
            'mdas' => Mda::active()->orderBy('name')->get(),
            'statuses' => GrievanceStatus::cases(),
        ]);
    }

    public function show(Request $request, Grievance $grievance, AuditLogger $audit): View
    {
        $this->authorize('view', $grievance);

        $grievance->load([
            'category',
            'relatedService',
            'selectedMda',
            'leadMda',
            'supportingMdas',
            'assignedOfficer',
            'slaPolicy',
            'assignments.mda',
            'assignments.officer',
            'events.actor',
            'messages.user',
            'attachments',
            'escalations',
        ]);

        // Audit log every staff view of a grievance record (PRD Section 5.2 & 14.2)
        $audit->log('grievance.viewed', $grievance);

        $mdaOfficers = $grievance->lead_mda_id
            ? User::query()->where('mda_id', $grievance->lead_mda_id)->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('admin.grievances.show', [
            'grievance' => $grievance,
            'mdas' => Mda::active()->orderBy('name')->get(),
            'mdaOfficers' => $mdaOfficers,
            'statuses' => GrievanceStatus::cases(),
        ]);
    }

    public function assign(Request $request, Grievance $grievance, ManageGrievanceAction $action): RedirectResponse
    {
        $this->authorize('triage', $grievance);

        $data = $request->validate([
            'lead_mda_id' => ['required', 'exists:mdas,id'],
            'supporting_mda_ids' => ['nullable', 'array'],
            'supporting_mda_ids.*' => ['exists:mdas,id'],
            'assigned_officer_id' => ['nullable', 'exists:users,id'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $action->assignToMda(
            $grievance,
            (int) $data['lead_mda_id'],
            $data['supporting_mda_ids'] ?? [],
            ! empty($data['assigned_officer_id']) ? (int) $data['assigned_officer_id'] : null,
            $data['reason'] ?? null,
            $request->user()
        );

        return back()->with('status', 'Grievance assigned to lead MDA.');
    }

    public function accept(Request $request, Grievance $grievance, ManageGrievanceAction $action): RedirectResponse
    {
        $this->authorize('handleMda', $grievance);
        $action->acceptByMda($grievance, $request->user());

        return back()->with('status', 'Case ownership accepted.');
    }

    public function returnToTriage(Request $request, Grievance $grievance, ManageGrievanceAction $action): RedirectResponse
    {
        $this->authorize('handleMda', $grievance);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $action->returnToTriage($grievance, $data['reason'], $request->user());

        return back()->with('status', 'Case returned to Central GRM triage.');
    }

    public function updateStatus(Request $request, Grievance $grievance, ManageGrievanceAction $action): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'summary' => ['nullable', 'string', 'max:2000'],
        ]);

        $toStatus = GrievanceStatus::from($data['status']);

        if (in_array($toStatus, [GrievanceStatus::Closed, GrievanceStatus::Rejected, GrievanceStatus::Reopened], true)) {
            $this->authorize('close', $grievance);
        } else {
            $this->authorize('handleMda', $grievance);
        }

        $action->transitionStatus($grievance, $toStatus, $data['summary'] ?? null, $request->user());

        return back()->with('status', "Case status updated to {$toStatus->label()}.");
    }

    public function addMessage(Request $request, Grievance $grievance, ManageGrievanceAction $action): RedirectResponse
    {
        $this->authorize('handleMda', $grievance);

        $data = $request->validate([
            'message_type' => ['required', 'in:internal_note,public_response,clarification_request'],
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $action->addMessage($grievance, $data['message_type'], $data['body'], $request->user());

        return back()->with('status', 'Message recorded.');
    }

    public function downloadAttachment(Grievance $grievance, GrievanceAttachment $attachment, AuditLogger $audit): StreamedResponse
    {
        $this->authorize('view', $grievance);
        abort_if($attachment->grievance_id !== $grievance->id, 404);
        abort_if(! Storage::disk($attachment->disk)->exists($attachment->file_path), 404);

        $audit->log('grievance.attachment_downloaded', $grievance, null, ['attachment' => $attachment->file_name]);

        return Storage::disk($attachment->disk)->download($attachment->file_path, $attachment->file_name);
    }
}
