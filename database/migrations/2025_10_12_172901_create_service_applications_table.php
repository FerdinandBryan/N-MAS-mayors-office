<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('service_applications', function (Blueprint $table) {
            $table->id();
            $table->integer('service_id');
            $table->string('service_name');
            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('purpose')->nullable();
            $table->string('status')->default('pending');
            $table->integer('checked_count')->default(0);
            $table->integer('uploaded_count')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_applications');
    }
};