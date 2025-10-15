<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulStudiengangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    //Verbindungstabelle für die Relationship Studiengang <-> Modul
    public function up()
    {
        Schema::create('modul_studiengang', function (Blueprint $table) {
           //Primärschlüssel Verbindungstabelle
           $table->id();
           //Relationsship in Schlüsseln
           $table->unsignedBigInteger('modul_id');
           $table->unsignedBigInteger('studiengang_id');
           $table->unique(['modul_id', 'studiengang_id']);
           $table->foreign('modul_id')->references('ModulID')->on('moduls')->onDelete('cascade');
           $table->foreign('studiengang_id')->references('StudiengangID')->on('studiengangs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modul_studiengang');
    }
}
