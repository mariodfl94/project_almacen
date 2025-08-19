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
        Schema::create('dumpdrunks', function (Blueprint $table) {
            $table->id();
          //   $table->date('date')->nullable();
             $table->string('plate')->nullable();
             $table->string('brand')->nullable();
             $table->string('color')->nullable();
             $table->string('model')->nullable();
             $table->double('capacity')->nullable();
             $table->unsignedBigInteger('id_chofer');
             $table->foreign('id_chofer')->references('id')->on('drivers');
           //  $table->longText('description')->nullable();
     
             $table->rememberToken();
             $table->timestamps();$table->softDeletes();
         });    }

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
