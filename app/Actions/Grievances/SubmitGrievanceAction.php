<?php

namespace App\Actions\Grievances;

use App\Enums\GrievanceStatus;
use App\Jobs\SendGrievanceAcknowledgement;
use App\Models\Grievance;
use App\Models\GrievanceAttachment;
use App\Models\GrievanceCategory;
use App\Models\GrievanceEvent;
use App\Services\Grm\ReferenceGenerator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SubmitGrievanceAction
{
    public function __construct(
        private ReferenceGenerator $referenceGenerator
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $attachments
     */
    public function execute(array $data, array $attachments = []): Grievance
    {
        $grievance = DB::transaction(function () use ($data, $attachments) {
            $category = GrievanceCategory::findOrFail($data['grievance_category_id']);
            $receivedAt = now();

            $grievance = Grievance::create([
                'reference_number' => $this->referenceGenerator->generate(),
                'complainant_name' => $data['complainant_name'],
                'complainant_email' => $data['complainant_email'] ?? null,
                'complainant_phone' => $data['complainant_phone'] ?? null,
                'preferred_channel' => $data['preferred_channel'] ?? 'email',
                'source_channel' => $data['source_channel'] ?? 'web_portal',
                'grievance_category_id' => $category->id,
                'related_service_id' => $data['related_service_id'] ?? null,
                'selected_mda_id' => $data['selected_mda_id'] ?? null,
                'lead_mda_id' => null, // Assigned centrally during triage (FR-GRM-008)
                'is_sensitive' => $category->is_sensitive,
                'status' => GrievanceStatus::Submitted->value,
                'priority' => 'normal',
                'issue_description' => $data['issue_description'],
                'received_at' => $receivedAt,
                'privacy_acknowledged' => true,
            ]);

            foreach ($attachments as $file) {
                $path = $file->store('attachments/'.$grievance->id, 'grm_private');
                GrievanceAttachment::create([
                    'grievance_id' => $grievance->id,
                    'disk' => 'grm_private',
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'checksum' => hash_file('sha256', $file->getRealPath()),
                    'is_public_to_complainant' => true,
                ]);
            }

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'event_type' => 'submitted',
                'from_status' => null,
                'to_status' => GrievanceStatus::Submitted->value,
                'description' => 'Complaint received into the Central GRM register.',
                'is_public' => true,
            ]);

            return $grievance;
        });

        // Dispatched after DB transaction commits (FR-GRM-005)
        SendGrievanceAcknowledgement::dispatch($grievance->id);

        return $grievance->fresh();
    }
}
