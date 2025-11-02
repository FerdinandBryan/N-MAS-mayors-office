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
        Schema::table('service_application_attachments', function (Blueprint $table) {
            $table->foreignId('service_application_id')->after('id')->constrained()->onDelete('cascade');
            $table->string('requirement_name')->after('service_application_id');
            $table->string('file_name')->after('requirement_name');
            $table->string('file_path')->after('file_name');
            $table->string('file_type')->after('file_path');
            $table->integer('file_size')->after('file_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_application_attachments', function (Blueprint $table) {
            $table->dropForeign(['service_application_id']);
            $table->dropColumn([
                'service_application_id',
                'requirement_name',
                'file_name',
                'file_path',
                'file_type',
                'file_size',
            ]);
        });
    }
};