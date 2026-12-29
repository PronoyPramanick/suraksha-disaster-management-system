<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_guidelines', function (Blueprint $table) {
            $table->id();
            $table->string('disaster_type', 40)->index();
            $table->string('phase', 20)->index();
            $table->string('title', 180);
            $table->text('instruction');
            $table->string('source_name', 180)->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['disaster_type', 'phase', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_guidelines');
    }
};
