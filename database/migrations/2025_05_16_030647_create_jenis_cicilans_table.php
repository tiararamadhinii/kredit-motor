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
        Schema::create('jenis_cicilans', function (Blueprint $table) {
            $table->id();
            $table->integer('lama_cicilan'); // int(11)
            $table->decimal('margin_kredit', 8, 2); // decimal(8,2)
            $table->timestamps(); // created_at dan updated_at
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_cicilans');
    }
};
