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
        Schema::create('shoppings', function (Blueprint $table) {
            $table->id();
            $table->string('article')->nullable();
           // $table->string('concept')->nullable();
            $table->date('date')->nullable();
            $table->integer('amount')->nullable();
            $table->string('cost_un')->nullable();
            $table->string('cost_to')->nullable();
            //$table->string('nit')->nullable();
         //   $table->unsignedBigInteger('id_user');
        //    $table->foreign('id_user')->references('id')->on('users');
            $table->unsignedBigInteger('id_provider');
            $table->foreign('id_provider')->references('id')->on('providers');
            $table->longText('description')->nullable();
            $table->rememberToken();
            $table->timestamps();$table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoppings');
    }
};
