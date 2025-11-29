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
        Schema::create('credit_applications', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->integer('id_vehicle');
            $table->string('nik');
            $table->string('name');
            $table->date('birthdate');
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->string('job')->nullable();
            $table->string('company_name')->nullable();
            $table->bigInteger('salary');
            $table->bigInteger('dp');
            $table->bigInteger('installment_per_month');
            $table->integer('tenor');
            $table->integer('month_progress')->default(0);
            $table->unsignedInteger('approved_by')->nullable();
            $table->text('note')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_applications');
    }
};
