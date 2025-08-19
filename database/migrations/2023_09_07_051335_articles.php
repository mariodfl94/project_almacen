<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->double('price')->nullable();  
            $table->integer('stock');
            $table->integer('cant_max')->nullable();
          //  $table->integer('codigo');
            $table->unsignedBigInteger('id_area');
            $table->foreign('id_area')->references('id')->on('areas');
            $table->string('status');
           // $table->foreign('id_status')->references('id')->on('states');
            $table->unsignedBigInteger('id_brand');
            $table->foreign('id_brand')->references('id')->on('brands');
            $table->unsignedBigInteger('id_category');
            $table->foreign('id_category')->references('id')->on('categories');
            
            $table->longText('description')->nullable();
    
         //   $table->string('role')->nullable();
         $table->rememberToken();
         $table->timestamps();$table->softDeletes();
           // $table->unique(['team_id', 'user_id']);*/
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article');
    }
};
