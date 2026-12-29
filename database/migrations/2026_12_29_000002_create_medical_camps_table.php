<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_camps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('operating_hours');
            $table->string('contact_phone');
            $table->text('services');
            $table->string('provider');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_camps');
    }
};
