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
        Schema::create('entrancearts', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
             $table->string('amount')->nullable();
             $table->unsignedBigInteger('id_area');
             $table->foreign('id_area')->references('id')->on('areas');
             $table->unsignedBigInteger('id_article');
             $table->foreign('id_article')->references('id')->on('articles');
             $table->longText('description')->nullable();
     
             $table->rememberToken();
             $table->timestamps();$table->softDeletes();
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
