<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('ci')->unique();
            //   $table->date('date')->nullable();
            $table->string('name')->nullable();
            $table->string('lastname')->nullable();
            $table->string('address')->nullable();
            $table->integer('phone')->nullable();
            $table->double('salary')->nullable();
            /* $table->unsignedBigInteger('id_article');
             $table->foreign('id_article')->references('id')->on('articles');*/
            //  $table->longText('description')->nullable();

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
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
