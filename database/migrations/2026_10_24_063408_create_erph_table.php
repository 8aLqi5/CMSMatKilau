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
        Schema::create('erph', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tajuk');
            $table->date('tarikh');
            $table->string('hari')->nullable();
            $table->string('masa')->nullable();
            $table->string('mata_pelajaran')->nullable();
            $table->string('kelas')->nullable();
            $table->text('standard_kandungan')->nullable();
            $table->text('standard_pembelajaran')->nullable();
            $table->text('objektif')->nullable();
            $table->text('aktiviti')->nullable();
            $table->text('refleksi')->nullable();
            $table->text('catatan')->nullable();
            $table->string('fail_path')->nullable();
            $table->string('status')->default('Draf'); // Draf, Menunggu Semakan, Lulus, Perlu Pembetulan
            $table->text('komen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erph');
    }
};
