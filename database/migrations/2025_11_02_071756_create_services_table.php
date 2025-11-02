<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->default('fas fa-clipboard');
            $table->text('description');
            $table->string('color')->default('from-blue-500 to-blue-600');
            $table->string('category')->default('assistive'); // assistive, financial, permits
            $table->json('requirements'); // Store as JSON array
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
};