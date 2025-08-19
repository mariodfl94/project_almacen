<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date')->nullable();
            $table->double('amount')->nullable();
            $table->unsignedBigInteger('id_mineral');
            $table->foreign('id_mineral')->references('id')->on('minerals');
            $table->unsignedBigInteger('id_area');
            $table->foreign('id_area')->references('id')->on('areas');
            $table->longText('observaciones')->nullable();
            $table->rememberToken();
            $table->timestamps(); $table->softDeletes();    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
