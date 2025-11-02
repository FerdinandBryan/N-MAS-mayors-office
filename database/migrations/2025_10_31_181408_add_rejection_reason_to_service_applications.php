<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_applications', function (Blueprint $table) {
            // Only add if column doesn't exist
            if (!Schema::hasColumn('service_applications', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            
            // Also ensure we have requirement_name in attachments table
            if (Schema::hasTable('service_application_attachments') 
                && !Schema::hasColumn('service_application_attachments', 'requirement_name')) {
                Schema::table('service_application_attachments', function (Blueprint $table) {
                    $table->string('requirement_name')->nullable()->after('file_size');
                });
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_applications', function (Blueprint $table) {
            if (Schema::hasColumn('service_applications', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
        });
        
        if (Schema::hasTable('service_application_attachments') 
            && Schema::hasColumn('service_application_attachments', 'requirement_name')) {
            Schema::table('service_application_attachments', function (Blueprint $table) {
                $table->dropColumn('requirement_name');
            });
        }
    }
};