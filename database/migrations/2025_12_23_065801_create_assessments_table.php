<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('assessments')) {
            Schema::table('assessments', function (Blueprint $table) {
                if (!Schema::hasColumn('assessments', 'total_marks')) {
                    $table->integer('total_marks')->default(0)->after('name');
                }

                if (!Schema::hasColumn('assessments', 'duration_minutes')) {
                    $table->integer('duration_minutes')
                          ->default(30)
                          ->after('total_marks');
                }
            });
        } else {
            Schema::create('assessments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('total_marks')->default(0);
                $table->integer('duration_minutes')->default(30);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assessments')) {
            Schema::table('assessments', function (Blueprint $table) {
                if (Schema::hasColumn('assessments', 'duration_minutes')) {
                    $table->dropColumn('duration_minutes');
                }

                if (Schema::hasColumn('assessments', 'total_marks')) {
                    $table->dropColumn('total_marks');
                }
            });
        }
    }
};
