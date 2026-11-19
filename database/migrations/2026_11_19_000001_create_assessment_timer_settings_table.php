<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_timer_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 100);
            $table->string('type', 10);
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number');
            $table->unsignedSmallInteger('time_limit_minutes');
            $table->timestamps();
            $table->unique(
                ['class_id', 'subject', 'type', 'quarter', 'sequence_number'],
                'assessment_timer_settings_scope_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_timer_settings');
    }
};
