<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_helplines', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('service_type', 120)->index();
            $table->string('phone_number', 100);
            $table->string('address', 500);
            $table->text('description')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_helplines');
    }
};
