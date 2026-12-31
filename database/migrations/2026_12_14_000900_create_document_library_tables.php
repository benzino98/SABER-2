<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('category_id')->constrained('document_categories')->restrictOnDelete();
            $table->foreignId('mda_id')->nullable()->constrained('mdas')->nullOnDelete();
            $table->string('document_type', 64)->default('Publication');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path');
            $table->string('disk', 32)->default('local');
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 128)->nullable();
            $table->string('reference_number', 64)->nullable();
            $table->string('version_number', 32)->nullable()->default('1.0');
            $table->string('language', 32)->default('English');
            $table->string('author_institution')->nullable();
            $table->date('publication_date')->nullable();
            $table->date('display_upload_date')->nullable();
            $table->string('display_upload_time', 8)->nullable();
            $table->timestamp('uploaded_at');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('draft');
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'publication_date']);
            $table->index(['category_id', 'status']);
            $table->index(['mda_id', 'status']);
            $table->index('document_type');
            $table->index('download_count');
        });

        Schema::create('document_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('document_tag_assignments', function (Blueprint $table) {
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->foreignId('document_tag_id')->constrained('document_tags')->cascadeOnDelete();
            $table->primary(['document_id', 'document_tag_id']);
        });

        Schema::create('document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->string('version_number', 32);
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path');
            $table->string('disk', 32)->default('local');
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 128)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['document_id', 'created_at']);
        });

        Schema::create('document_download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('downloaded_at')->useCurrent();

            $table->index(['document_id', 'downloaded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_download_logs');
        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('document_tag_assignments');
        Schema::dropIfExists('document_tags');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_categories');
    }
};
