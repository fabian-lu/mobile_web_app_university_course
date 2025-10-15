<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuchungsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buchungs', function (Blueprint $table) {
            $table->bigIncrements('BuchungID');
            $table->string('Uhrzeit');
            $table->date('Datum');
            $table->integer('RaumgroesseInPersonen');
            //Fremschlüssel und Integrität sicherstellen
            $table->string('raum_id')->unique();
            $table->foreign('raum_id')->references('RaumBezeichnung')->on('raums')->onDelete('cascade');;
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buchungs');
    }
}
