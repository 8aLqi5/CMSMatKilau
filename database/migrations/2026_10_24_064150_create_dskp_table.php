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
        Schema::create('dskp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tajuk');
            $table->string('subjek');
            $table->string('tahun_tingkatan'); // Cth: Tahun 1, Tahun 5
            $table->string('kod_subjek')->nullable();
            $table->string('versi')->default('KSSR Semakan 2017');
            $table->string('fail_path');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dskp');
    }
};
