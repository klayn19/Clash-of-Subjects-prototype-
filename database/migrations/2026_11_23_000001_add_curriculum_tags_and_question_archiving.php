<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'topic')) {
                $table->string('topic', 150)->nullable();
            }
            if (!Schema::hasColumn('questions', 'learning_competency')) {
                $table->string('learning_competency', 500)->nullable();
            }
            if (!Schema::hasColumn('questions', 'archived_at')) {
                $table->timestamp('archived_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            foreach (['topic', 'learning_competency', 'archived_at'] as $column) {
                if (Schema::hasColumn('questions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
