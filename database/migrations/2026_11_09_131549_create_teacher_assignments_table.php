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
        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('subjek');          // Cth: 'Sains', 'Matematik'
            $table->integer('tahun');          // Cth: 4, 5, 6
            $table->string('kelas');           // Cth: '5 Kilau', '4 Maju'
            $table->string('sesi')->default('2026/2027'); // Sesi persekolahan
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_assignments');
    }
};
