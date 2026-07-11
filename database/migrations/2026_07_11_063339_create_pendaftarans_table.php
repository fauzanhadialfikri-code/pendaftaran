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
   Schema::create('pendaftarans', function (Blueprint $table) {

    $table->id();

    $table->foreignId('calon_siswa_id')->constrained()->cascadeOnDelete();

    $table->foreignId('jurusan_id')->constrained()->cascadeOnDelete();

    $table->string('no_pendaftaran')->unique();

    $table->date('tanggal_daftar');

    $table->enum('status',[
        'Draft',
        'Menunggu Verifikasi',
        'Terverifikasi',
        'Ditolak'
    ])->default('Draft');

    $table->enum('status_kelulusan',[
        'Belum Diproses',
        'Lulus',
        'Cadangan',
        'Tidak Lulus'
    ])->default('Belum Diproses');

    $table->timestamps();

});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
