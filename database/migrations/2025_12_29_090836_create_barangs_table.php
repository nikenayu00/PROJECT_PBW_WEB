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
    Schema::create('barang', function (Blueprint $table) {
        $table->id('ID_BARANG');
        $table->string('NAMA_BARANG');
        
        $table->unsignedBigInteger('KATEGORI_ID')->nullable();
        $table->foreign('KATEGORI_ID')
              ->references('ID_KATEGORI')
              ->on('kategori')
              ->onDelete('cascade');

        $table->unsignedBigInteger('LOKASI_ID')->nullable();
        $table->foreign('LOKASI_ID')
              ->references('ID_LOKASI')
              ->on('lokasi')
              ->onDelete('cascade');

        $table->integer('JUMLAH')->default(0);
        $table->date('TANGGAL_PEROLEHAN')->nullable();
        $table->string('JENIS_INVENTARIS')->nullable();
        $table->bigInteger('HARGA_PEROLEHAN')->nullable();
        $table->string('KONDISI')->default('baik');
        $table->date('TANGGAL_INPUT')->nullable();
        $table->timestamp('CREATED_AT')->nullable();
        $table->timestamp('UPDATED_AT')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
