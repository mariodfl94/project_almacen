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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('brand')->nullable();
            $table->string('area')->nullable();
         //   $table->string('idarticle')->nullable();
        /*    $table->unsignedBigInteger('id_article');
 
            $table->foreign('id_article')->references('id')->on('articles');*/
            $table->rememberToken();
            $table->timestamps();    $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};

