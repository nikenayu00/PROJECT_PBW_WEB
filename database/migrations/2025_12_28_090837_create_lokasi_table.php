<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id('ID_LOKASI');
            $table->string('NAMA_LOKASI');
            $table->text('KETERANGAN')->nullable();
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
