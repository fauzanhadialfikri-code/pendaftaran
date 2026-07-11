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
 Schema::create('nilai_seleksis', function (Blueprint $table) {
    $table->id();

    $table->foreignId('pendaftaran_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->decimal('nilai_rapor',5,2);
    $table->decimal('nilai_tes',5,2);
    $table->decimal('nilai_wawancara',5,2);

    $table->decimal('nilai_akhir',5,2);

    $table->enum('status',[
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
        Schema::dropIfExists('nilai_seleksis');
    }
};
