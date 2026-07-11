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
    Schema::create('pengumumen', function (Blueprint $table) {

        $table->id();

        $table->foreignId('pendaftaran_id')->constrained()->cascadeOnDelete();

        $table->enum('status',[
            'Lulus',
            'Tidak Lulus',
            'Cadangan'
        ]);

        $table->date('tanggal_pengumuman');

        $table->text('keterangan')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumumen');
    }
};
