<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GrievanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Grievance;
use App\Models\Mda;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $baseQuery = Grievance::query()->visibleToUser($user);

        if ($request->filled('from')) {
            $baseQuery->whereDate('received_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $baseQuery->whereDate('received_at', '<=', $request->input('to'));
        }

        $total = (clone $baseQuery)->count();
        $untriaged = (clone $baseQuery)->whereNull('lead_mda_id')->count();
        $addressed = (clone $baseQuery)->whereNotNull('addressed_at')->count();
        $closed = (clone $baseQuery)->where('status', GrievanceStatus::Closed->value)->count();
        $overdue = (clone $baseQuery)
            ->whereNotNull('due_at')
            ->whereNull('addressed_at')
            ->whereNotIn('status', [GrievanceStatus::Closed->value, GrievanceStatus::Rejected->value])
            ->where('due_at', '<', now())
            ->count();

        $byMda = Mda::query()
            ->where('is_active', true)
            ->withCount([
                'services as published_services_count',
            ])
            ->orderBy('name')
            ->get()
            ->map(function (Mda $mda) use ($user) {
                $mdaQuery = Grievance::query()->visibleToUser($user)->where('lead_mda_id', $mda->id);

                return [
                    'mda' => $mda,
                    'total' => (clone $mdaQuery)->count(),
                    'addressed' => (clone $mdaQuery)->whereNotNull('addressed_at')->count(),
                    'overdue' => (clone $mdaQuery)->whereNotNull('due_at')->whereNull('addressed_at')->where('due_at', '<', now())->count(),
                ];
            });

        return view('admin.reports.index', compact('total', 'untriaged', 'addressed', 'closed', 'overdue', 'byMda'));
    }

    public function exportCsv(Request $request, AuditLogger $audit): StreamedResponse
    {
        $user = $request->user();
        $includePii = $request->boolean('include_pii') && $user->hasPermission('grm.export_pii');

        if ($request->boolean('include_pii') && ! $user->hasPermission('grm.export_pii')) {
            abort(403, 'You are not authorised to export complainant contact details.');
        }

        $rows = Grievance::query()
            ->visibleToUser($user)
            ->with(['leadMda', 'category'])
            ->when($request->filled('from'), fn ($q) => $q->whereDate('received_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('received_at', '<=', $request->input('to')))
            ->orderByDesc('received_at')
            ->get();

        $audit->log('grievance.register_exported', null, null, [
            'format' => 'csv',
            'count' => $rows->count(),
            'included_pii' => $includePii,
        ]);

        $filename = 'grm-central-register-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows, $includePii) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = [
                'Reference Number',
                'Date Received (' . config('portal.display_timezone') . ')',
                'Category',
                'Issue Description',
                'Lead MDA',
                'Date Assigned',
                'Current Status',
                'MDA Action / Resolution Summary',
                'Date Addressed',
                'Date Closed',
            ];

            if ($includePii) {
                array_splice($headers, 1, 0, ['Complainant Name', 'Complainant Email', 'Complainant Phone']);
            }

            fputcsv($handle, $headers);

            $tz = config('portal.display_timezone');
            foreach ($rows as $g) {
                $line = [
                    $g->reference_number,
                    $g->received_at?->timezone($tz)->format('Y-m-d H:i'),
                    $g->category?->name,
                    $g->issue_description,
                    $g->leadMda?->name ?? 'Central Triage',
                    $g->assigned_at?->timezone($tz)->format('Y-m-d H:i') ?? '',
                    $g->status->label(),
                    $g->resolution_summary ?? '',
                    $g->addressed_at?->timezone($tz)->format('Y-m-d H:i') ?? '',
                    $g->closed_at?->timezone($tz)->format('Y-m-d H:i') ?? '',
                ];

                if ($includePii) {
                    array_splice($line, 1, 0, [
                        $g->complainant_name,
                        $g->complainant_email ?? '',
                        $g->complainant_phone ?? '',
                    ]);
                }

                fputcsv($handle, $line);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printRegister(Request $request, AuditLogger $audit): View
    {
        $user = $request->user();
        $includePii = $request->boolean('include_pii') && $user->hasPermission('grm.export_pii');

        $rows = Grievance::query()
            ->visibleToUser($user)
            ->with(['leadMda', 'category'])
            ->orderByDesc('received_at')
            ->limit(200)
            ->get();

        $audit->log('grievance.register_printed', null, null, ['count' => $rows->count(), 'included_pii' => $includePii]);

        return view('admin.reports.print', compact('rows', 'includePii'));
    }
}
