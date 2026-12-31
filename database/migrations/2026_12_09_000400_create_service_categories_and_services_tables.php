<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('lead_mda_id')->constrained('mdas')->restrictOnDelete();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->text('eligibility')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_location')->nullable();
            $table->string('online_application_url')->nullable();
            $table->string('office_address')->nullable();
            $table->string('contact_phone', 64)->nullable();
            $table->string('contact_email')->nullable();
            $table->string('opening_hours')->nullable();
            $table->string('dli_tag', 64)->nullable();
            $table->string('status', 32)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->date('effective_date')->nullable();
            $table->date('review_date')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_demo_record')->default(false);
            $table->timestamps();

            $table->index(['status', 'service_category_id']);
            $table->index(['lead_mda_id', 'status']);
        });

        Schema::create('service_supporting_mda', function (Blueprint $table) {
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mda_id')->constrained('mdas')->cascadeOnDelete();
            $table->primary(['service_id', 'mda_id']);
        });

        Schema::create('service_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('step_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['service_id', 'step_number']);
        });

        Schema::create('service_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('amount', 14, 2)->nullable();
            $table->string('currency', 8)->default('NGN');
            $table->string('unit', 64)->nullable();
            $table->string('payment_channel')->nullable();
            $table->string('legal_basis')->nullable();
            $table->date('effective_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_slas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('turnaround_value')->nullable();
            $table->string('turnaround_unit', 32)->default('working_days');
            $table->text('conditions')->nullable();
            $table->string('approving_authority')->nullable();
            $table->date('effective_date')->nullable();
            $table->boolean('is_signed')->default(false);
            $table->timestamps();
        });

        Schema::create('legal_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('section_reference')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_references');
        Schema::dropIfExists('service_slas');
        Schema::dropIfExists('service_fees');
        Schema::dropIfExists('service_requirements');
        Schema::dropIfExists('service_steps');
        Schema::dropIfExists('service_supporting_mda');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
    }
};
