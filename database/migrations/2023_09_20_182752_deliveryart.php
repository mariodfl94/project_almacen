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
        Schema::create('deliveryarts', function (Blueprint $table) {
            $table->id();
            $table->date('date_ent')->nullable();
            $table->time('time')->nullable();

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('users');
            $table->unsignedBigInteger('id_article');
            $table->foreign('id_article')->references('id')->on('articles');
            $table->string('amount')->nullable();
            $table->boolean('tipo')->nullable();
            $table->date('date_dev')->nullable();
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
