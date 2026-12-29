<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shelters', function (Blueprint $table) {
            $table->string('opening_hours')->nullable();
            $table->string('contact_details')->nullable();
            $table->string('operational_status')->default('Unknown');
        });
    }

    public function down(): void
    {
        Schema::table('shelters', function (Blueprint $table) {
            $table->dropColumn(['opening_hours', 'contact_details', 'operational_status']);
        });
    }
};
