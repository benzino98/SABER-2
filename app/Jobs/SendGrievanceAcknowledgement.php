<?php

namespace App\Jobs;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceEvent;
use App\Models\GrievanceNotification;
use App\Services\Grm\SmsGatewayInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendGrievanceAcknowledgement implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $grievanceId
    ) {}

    public function handle(SmsGatewayInterface $sms): void
    {
        $grievance = Grievance::find($this->grievanceId);
        if (! $grievance) {
            return;
        }

        $body = sprintf(
            "Your grievance has been received by the %s Central GRM.\nReference Number: %s\nDate Received: %s (%s)\nTrack your case at: %s\nFor assistance, contact the Central GRM Secretariat.",
            config('portal.state_name'),
            $grievance->reference_number,
            $grievance->received_at->timezone(config('portal.display_timezone'))->format('d M Y H:i'),
            config('portal.display_timezone'),
            route('grm.track', ['reference' => $grievance->reference_number])
        );

        $sentAny = false;

        if ($grievance->complainant_email) {
            $notif = GrievanceNotification::create([
                'grievance_id' => $grievance->id,
                'notification_type' => 'acknowledgement',
                'channel' => 'email',
                'destination' => $grievance->complainant_email,
                'status' => 'queued',
                'attempt_count' => 1,
            ]);

            try {
                Mail::raw($body, function ($message) use ($grievance) {
                    $message->to($grievance->complainant_email)
                        ->subject("Grievance Acknowledgement: {$grievance->reference_number}");
                });

                $notif->update(['status' => 'sent', 'sent_at' => now()]);
                $sentAny = true;
            } catch (\Throwable $e) {
                $notif->update([
                    'status' => 'failed',
                    'error_message' => mb_substr($e->getMessage(), 0, 500),
                ]);
                throw $e;
            }
        }

        if ($grievance->complainant_phone) {
            $notif = GrievanceNotification::create([
                'grievance_id' => $grievance->id,
                'notification_type' => 'acknowledgement',
                'channel' => 'sms',
                'destination' => $grievance->complainant_phone,
                'status' => 'queued',
                'attempt_count' => 1,
            ]);

            $ok = $sms->send($grievance->complainant_phone, "GRM Ref {$grievance->reference_number} received. Track at ".route('grm.track'));
            $notif->update([
                'status' => $ok ? 'sent' : 'failed',
                'sent_at' => $ok ? now() : null,
            ]);
            if ($ok) {
                $sentAny = true;
            }
        }

        if ($sentAny && $grievance->status === GrievanceStatus::Submitted) {
            $grievance->update([
                'status' => GrievanceStatus::Acknowledged->value,
                'acknowledged_at' => now(),
            ]);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'event_type' => 'acknowledged',
                'from_status' => GrievanceStatus::Submitted->value,
                'to_status' => GrievanceStatus::Acknowledged->value,
                'description' => 'Acknowledgement notification sent to complainant.',
                'is_public' => true,
            ]);
        }
    }
}
