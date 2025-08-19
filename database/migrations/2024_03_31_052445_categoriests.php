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
        Schema::create('categoriests', function (Blueprint $table) {
            $table->id();
            $table->string('categories')->nullable();
            $table->rememberToken();
         //   $table->string('idarticle')->nullable();
         /*   $table->unsignedBigInteger('id_article');
 
            $table->foreign('id_article')->references('id')->on('articles');*/
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
