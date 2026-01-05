<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->id('ID_ADMIN');
            $table->string('KODE_ADMIN', 10)->unique();
            $table->string('USERNAME', 50)->unique();
            $table->string('PASSWORD');
            $table->string('NAMA_ADMIN', 100);
            $table->string('JABATAN', 50);
            $table->string('EMAIL')->nullable()->unique();
            $table->string('NO_TELEPON', 20)->nullable();
            $table->string('ALAMAT')->nullable();
            $table->string('AVATAR')->nullable();
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ADMIN_ID')->nullable();
            $table->foreign('ADMIN_ID')
                  ->references('ID_ADMIN')
                  ->on('admin')
                  ->nullOnDelete();
            $table->unsignedBigInteger('BARANG_ID')->nullable();
            $table->foreign('BARANG_ID')
                  ->references('ID_BARANG')
                  ->on('barang')
                  ->nullOnDelete();
            $table->dateTime('WAKTU_AKTIVITAS');
            $table->string('JENIS_AKTIVITAS', 50);
            $table->string('KETERANGAN', 255)->nullable();
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('admin');
    }
};
