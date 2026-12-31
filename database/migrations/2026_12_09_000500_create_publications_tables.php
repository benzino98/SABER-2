<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('document_type', 64);
            $table->foreignId('mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->foreignId('related_service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('dli_tag', 64)->nullable();
            $table->date('publication_date');
            $table->date('effective_date')->nullable();
            $table->date('review_date')->nullable();
            $table->string('status', 32)->default('draft');
            $table->foreignId('superseded_by_id')->nullable()->constrained('publications')->nullOnDelete();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_demo_record')->default(false);
            $table->timestamps();

            $table->index(['status', 'document_type']);
            $table->index(['mda_id', 'publication_date']);
        });

        Schema::create('publication_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->string('version_number', 32);
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 128)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestamps();

            $table->index(['publication_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_versions');
        Schema::dropIfExists('publications');
    }
};
