<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rpt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tajuk');
            $table->string('subjek');
            $table->string('tahun_tingkatan');
            $table->string('tahun_akademik')->default('2026');
            $table->string('versi')->default('V1.0');
            $table->string('fail_path');
            $table->string('status')->default('Menunggu Semakan'); // Menunggu Semakan, Lulus, Perlu Pembetulan
            $table->text('komen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rpt');
    }
};
