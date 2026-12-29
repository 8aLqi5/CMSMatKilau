<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pbd_standards', function (Blueprint $table) {
            $table->id();
            $table->string('subjek', 100);
            $table->string('tahun_tingkatan', 50);
            $table->string('standard_pembelajaran', 255);
            $table->timestamps();
            $table->unique(['subjek', 'tahun_tingkatan', 'standard_pembelajaran'], 'pbd_standard_unique');
        });

        Schema::create('pbd_standard_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pbd_standard_id')->constrained('pbd_standards')->cascadeOnDelete();
            $table->string('pentaksiran', 100);
            $table->unsignedTinyInteger('tahap_penguasaan');
            $table->timestamps();
            $table->unique(
                ['student_id', 'pbd_standard_id', 'pentaksiran'],
                'pbd_standard_score_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pbd_standard_scores');
        Schema::dropIfExists('pbd_standards');
    }
};
