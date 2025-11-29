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
        Schema::create('pengirimen', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice', 255);
            $table->dateTime('tgl_kirim');
            $table->dateTime('tgl_tiba');
            $table->enum('status_kirim', ['Sedang Dikirim', 'Tiba Di Tujuan']);
            $table->string('nama_kurir', 30);
            $table->string('telpon_kurir', 15);
            $table->string('bukti_foto', 255);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('id_kredit');
            $table->timestamps(); // created_at dan updated_at
        
            $table->foreign('id_kredit')->references('id')->on('credit_applications');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengirimen');
    }
};
