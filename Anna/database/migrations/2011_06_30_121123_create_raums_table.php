<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRaumsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('raums', function (Blueprint $table) {
            $table->string('RaumBezeichnung');
            $table->primary('RaumBezeichnung');
            //Fremschlüssel und Integrität sicherstellen
            $table->string('gebaeude_id');
            $table->foreign('gebaeude_id')->references('GebaeudeName')->on('gebaeudes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('raums');
    }
}
