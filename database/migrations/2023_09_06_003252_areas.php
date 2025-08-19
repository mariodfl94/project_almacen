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
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            //   $table->date('date')->nullable();
            $table->string('area')->nullable();
            $table->double('cant_max')->nullable();
            $table->double('cant_total')->nullable();
            $table->unsignedBigInteger('id_almacen');
            $table->foreign('id_almacen')->references('id')->on('stores');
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
        Schema::dropIfExists('area');
    }
};
