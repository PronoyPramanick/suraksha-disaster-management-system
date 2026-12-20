<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('volunteer_applications', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('volunteer_id')->nullable()->unique()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('volunteer_applications', function (Blueprint $table) {
            $table->dropUnique(['volunteer_id']);
            $table->dropColumn('volunteer_id');
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
