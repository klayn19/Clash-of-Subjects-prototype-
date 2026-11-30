<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_access_codes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id');
            $table->unsignedBigInteger('class_id');
            $table->string('subject', 100);
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number');
            $table->char('code_hash', 64)->unique();
            $table->text('code_encrypted');
            $table->timestamps();

            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->unique(['class_id', 'subject', 'quarter', 'sequence_number'], 'exam_access_codes_set_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_access_codes');
    }
};
