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
        Schema::create('kredits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pengajuan_kredit');
            $table->unsignedBigInteger('id_metode_bayar');
            $table->date('tgl_mulai_kredit');
            $table->date('tgl_selesai_kredit');
            $table->double('sisa_kredit', 15, 2);
            $table->enum('status_kredit', ['Dicicil', 'Macet', 'Lunas']);
            $table->string('keterangan_status_kredit', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_pengajuan_kredit')->references('id')->on('pengajuan_kredits')->onDelete('cascade');
            $table->foreign('id_metode_bayar')->references('id')->on('metode_bayars')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kredits');
    }
};
