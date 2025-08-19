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
        Schema::create('exits', function (Blueprint $table) {
            $table->id();
         
             $table->date('date')->nullable();
             $table->string('amount')->nullable();
             $table->string('destiny')->nullable();
             $table->unsignedBigInteger('id_area');
             $table->foreign('id_area')->references('id')->on('areas');
             $table->unsignedBigInteger('id_volqueta');
             $table->foreign('id_volqueta')->references('id')->on('dumpdrunks');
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
        Schema::dropIfExists('exits');
    }
};
