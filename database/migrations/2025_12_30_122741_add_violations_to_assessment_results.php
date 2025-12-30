<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('assessment_results', function (Blueprint $table) {
            $table->unsignedTinyInteger('violations_count')
                ->default(0)
                ->after('score');
        });
    }

    public function down()
    {
        Schema::table('assessment_results', function (Blueprint $table) {
            $table->dropColumn('violations_count');
        });
    }
};
