<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grievance_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('default_mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->boolean('is_sensitive')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('grievance_sla_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->foreignId('grievance_category_id')->nullable()->constrained('grievance_categories')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('priority', 16)->default('normal');
            $table->unsignedInteger('target_value');
            $table->string('target_unit', 32)->default('working_days'); // hours, working_days, calendar_days
            $table->string('working_hours_start', 8)->default('08:00');
            $table->string('working_hours_end', 8)->default('16:00');
            $table->json('working_days')->nullable(); // [1,2,3,4,5]
            $table->boolean('pause_on_awaiting_complainant')->default(true);
            $table->unsignedInteger('escalation_after_percent')->default(100);
            $table->boolean('is_signed')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('grievances', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 32)->unique();
            $table->text('complainant_name'); // encrypted at rest
            $table->text('complainant_email')->nullable(); // encrypted at rest
            $table->text('complainant_phone')->nullable(); // encrypted at rest
            $table->string('preferred_channel', 16)->default('email');
            $table->string('source_channel', 32)->default('web_portal');
            $table->foreignId('grievance_category_id')->constrained('grievance_categories')->restrictOnDelete();
            $table->foreignId('related_service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('selected_mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->foreignId('lead_mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sla_policy_id')->nullable()->constrained('grievance_sla_policies')->nullOnDelete();
            $table->boolean('is_sensitive')->default(false);
            $table->string('status', 32)->default('submitted');
            $table->string('priority', 16)->default('normal');
            $table->text('issue_description');
            $table->timestamp('received_at');
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->unsignedInteger('total_paused_seconds')->default(0);
            $table->timestamp('addressed_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->text('resolution_summary')->nullable();
            $table->string('tracking_otp_hash')->nullable();
            $table->timestamp('tracking_otp_expires_at')->nullable();
            $table->boolean('privacy_acknowledged')->default(true);
            $table->boolean('is_demo_record')->default(false);
            $table->timestamps();

            $table->index(['status', 'lead_mda_id']);
            $table->index(['received_at', 'due_at']);
            $table->index('is_sensitive');
        });

        Schema::create('grievance_supporting_mda', function (Blueprint $table) {
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mda_id')->constrained('mdas')->cascadeOnDelete();
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['grievance_id', 'mda_id']);
        });

        Schema::create('grievance_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mda_id')->constrained('mdas')->restrictOnDelete();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('role', 16)->default('lead'); // lead, support
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('reassigned_at')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->index(['grievance_id', 'mda_id']);
        });

        Schema::create('grievance_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 64);
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32)->nullable();
            $table->text('description');
            $table->boolean('is_public')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['grievance_id', 'created_at']);
        });

        Schema::create('grievance_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('message_type', 32); // internal_note, public_response, clarification_request, complainant_reply
            $table->text('body');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['grievance_id', 'message_type']);
        });

        Schema::create('grievance_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 32)->default('grm_private');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 128)->nullable();
            $table->boolean('is_public_to_complainant')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('grievance_escalations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('escalation_level')->default(1);
            $table->text('reason');
            $table->foreignId('escalated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('escalated_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('grievance_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grievance_id')->constrained()->cascadeOnDelete();
            $table->string('notification_type', 64);
            $table->string('channel', 16); // email, sms
            $table->string('destination');
            $table->string('status', 16)->default('queued'); // queued, sent, failed
            $table->unsignedInteger('attempt_count')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grievance_notifications');
        Schema::dropIfExists('grievance_escalations');
        Schema::dropIfExists('grievance_attachments');
        Schema::dropIfExists('grievance_messages');
        Schema::dropIfExists('grievance_events');
        Schema::dropIfExists('grievance_assignments');
        Schema::dropIfExists('grievance_supporting_mda');
        Schema::dropIfExists('grievances');
        Schema::dropIfExists('grievance_sla_policies');
        Schema::dropIfExists('grievance_categories');
    }
};
