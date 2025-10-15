<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePruefungRaumTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    //Verbindungstabelle Pruefung <-> Raum
    public function up()
    {
        Schema::create('pruefung_raum', function (Blueprint $table) {
            //Primärschlüssel Verbindungstabelle
            $table->id();
            //Relationsship in Schlüsseln
            $table->unsignedBigInteger('pruefung_id');
            $table->string('raum_id');
            $table->unique(['pruefung_id', 'raum_id']);
            $table->foreign('pruefung_id')->references('PruefungID')->on('pruefungs')->onDelete('cascade');
            $table->foreign('raum_id')->references('RaumBezeichnung')->on('raums')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pruefung_raum');
    }
}
