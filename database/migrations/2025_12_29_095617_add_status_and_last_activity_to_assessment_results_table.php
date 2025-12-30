<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assessment_results', function (Blueprint $table) {
            $table->enum('status', ['in_progress', 'completed'])
                  ->default('in_progress')
                  ->after('submitted_at');

            $table->timestamp('last_activity_at')
                  ->nullable()
                  ->after('started_at');
        });
    }

    public function down(): void
    {
        Schema::table('assessment_results', function (Blueprint $table) {
            $table->dropColumn(['status', 'last_activity_at']);
        });
    }
};
