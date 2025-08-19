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
    public function up()
    {
        Schema::create('expanse_es', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('use')->nullable();
            $table->string('destiny')->nullable();
            $table->double('amount')->nullable();
             $table->unsignedBigInteger('id_explosive');
             $table->foreign('id_explosive')->references('id')->on('fuels');
             $table->unsignedBigInteger('id_user');
             $table->foreign('id_user')->references('id')->on('users');
             
             $table->longText('description')->nullable();
     
             $table->rememberToken();
             $table->timestamps();
         });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
