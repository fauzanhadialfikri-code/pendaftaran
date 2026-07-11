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
    Schema::create('calon_siswas', function (Blueprint $table) {

        $table->id();

        $table->foreignId('user_id')->constrained()->cascadeOnDelete();

        $table->string('nisn')->unique();
        $table->string('nik')->unique();

        $table->string('nama_lengkap');

        $table->string('tempat_lahir');

        $table->date('tanggal_lahir');

        $table->enum('jenis_kelamin',['L','P']);

        $table->string('agama');

        $table->text('alamat');

        $table->string('no_hp');

        $table->string('nama_ayah');

        $table->string('nama_ibu');

        $table->string('asal_sekolah');

        $table->year('tahun_lulus');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_siswas');
    }
};
