<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->string('enrollment_code', 6)->nullable()->unique();
        });

        foreach (DB::table('sections')->whereNull('enrollment_code')->pluck('id') as $sectionId) {
            do {
                $code = (string) random_int(100000, 999999);
            } while (DB::table('sections')->where('enrollment_code', $code)->exists());

            DB::table('sections')
                ->where('id', $sectionId)
                ->update(['enrollment_code' => $code]);
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropUnique(['enrollment_code']);
            $table->dropColumn('enrollment_code');
        });
    }
};
