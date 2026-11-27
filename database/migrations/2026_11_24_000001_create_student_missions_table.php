<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'mission_points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('mission_points')->default(0);
            });
        }

        if (!Schema::hasTable('student_missions')) {
            Schema::create('student_missions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->string('mission_key');
                $table->date('mission_date');
                $table->unsignedInteger('progress')->default(0);
                $table->unsignedInteger('target')->default(1);
                $table->unsignedInteger('reward_points')->default(10);
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('claimed_at')->nullable();
                $table->timestamps();

                $table->unique(['student_id', 'mission_key', 'mission_date']);
                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_missions');
        if (Schema::hasColumn('users', 'mission_points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('mission_points');
            });
        }
    }
};
