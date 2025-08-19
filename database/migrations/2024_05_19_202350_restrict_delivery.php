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
        Schema::create('restrict_deliveries', function (Blueprint $table) {
            $table->id();
            $table->text('cargo')->nullable();
            $table->text('article')->nullable();
       //     $table->integer('cant_min')->nullable();
            $table->integer('cant_max')->nullable();
            $table->integer('diario')->nullable();
            /*          $table->unsignedBigInteger('id_area');
                        $table->foreign('id_area')->references('id')->on('areas');
            */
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
