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
        Schema::create('angsurans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_kredit');
            $table->date('tgl_bayar');
            $table->integer('angsuran_ke');
            $table->double('total_bayar', 15, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps(); // created_at dan updated_at
        
            $table->foreign('id_kredit')->references('id')->on('kredits')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('angsurans');
    }
};
