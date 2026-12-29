<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shelters', function (Blueprint $table) {
            $table->unsignedInteger('maximum_capacity')->default(0);
            $table->unsignedInteger('occupied_spaces')->default(0);
            $table->timestamp('occupancy_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shelters', function (Blueprint $table) {
            $table->dropColumn(['maximum_capacity', 'occupied_spaces', 'occupancy_updated_at']);
        });
    }
};
