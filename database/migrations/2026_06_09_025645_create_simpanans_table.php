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
    Schema::create('simpanans', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        // Relasi One-to-Many ke tabel anggota
        $table->foreignId('anggota_id')->constrained('anggotas')->onDelete('cascade');
        $table->string('jenis_simpanan'); // Misal: Pokok, Wajib, Sukarela
        $table->decimal('jumlah', 12, 2); // Tipe data finansial yang aman
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simpanans');
    }
};
