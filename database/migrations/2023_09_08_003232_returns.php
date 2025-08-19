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

    public function up(): void
    {
        Schema::create('returnes', function (Blueprint $table) {
            $table->id();
            
            $table->date('date_e')->nullable();
            $table->date('date_d')->nullable();
            $table->integer('amount')->nullable();
            $table->unsignedBigInteger('id_article');
            $table->foreign('id_article')->references('id')->on('articles');
            $table->unsignedBigInteger('id_shopping');
            $table->foreign('id_shopping')->references('id')->on('shoppings');
            $table->longText('obs')->nullable();
            $table->rememberToken();
            $table->timestamps();$table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return');
    }
};

