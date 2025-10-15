<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulNutzerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    //Verbindungstabelle für die Relationship Modul <-> Nutzer
    public function up()
    {
        Schema::create('modul_nutzer', function (Blueprint $table) {
            //Primärschlüssel Verbindungstabelle
            $table->id();
            //Relationsship in Schlüsseln
            $table->unsignedBigInteger('modul_id');
            $table->integer('nutzer_id');
            $table->unique(['modul_id', 'nutzer_id']);
            $table->foreign('modul_id')->references('ModulID')->on('moduls')->onDelete('cascade');
            $table->foreign('nutzer_id')->references('MatrikelNr')->on('nutzers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modul_nutzer');
    }
}
