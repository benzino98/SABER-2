<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mdas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('acronym', 32)->nullable();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('parent_ministry')->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 64)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('office_hours')->nullable();
            $table->string('escalation_contact_name')->nullable();
            $table->string('escalation_contact_email')->nullable();
            $table->string('escalation_contact_phone', 64)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_grm_operational')->default(false);
            $table->boolean('is_demo_record')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'is_grm_operational']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mdas');
    }
};
