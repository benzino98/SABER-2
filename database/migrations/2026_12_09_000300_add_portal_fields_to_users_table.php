<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('mda_id')->nullable()->after('id')->constrained('mdas')->nullOnDelete();
            $table->string('phone', 64)->nullable()->after('email');
            $table->string('job_title')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('password');
            $table->boolean('mfa_enabled')->default(false)->after('is_active');
            $table->text('mfa_secret')->nullable()->after('mfa_enabled');
            $table->timestamp('last_login_at')->nullable()->after('mfa_secret');
            $table->boolean('is_demo_record')->default(false)->after('last_login_at');

            $table->index(['mda_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mda_id']);
            $table->dropColumn([
                'mda_id',
                'phone',
                'job_title',
                'is_active',
                'mfa_enabled',
                'mfa_secret',
                'last_login_at',
                'is_demo_record',
            ]);
        });
    }
};
