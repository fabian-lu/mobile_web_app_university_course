<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNachrichtenStudiengangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

     //Verbindungstabelle für die Relationship Nachrichten <-> Studiengang
    public function up()
    {
        Schema::create('nachrichten_studiengang', function (Blueprint $table) {
            //Primärschlüssel Verbindungstabelle
            $table->id();
            //Relationsship in Schlüsseln
            $table->unsignedBigInteger('nachrichten_id');
            $table->unsignedBigInteger('studiengang_id');
            $table->unique(['nachrichten_id', 'studiengang_id']);
            $table->foreign('nachrichten_id')->references('NachrichtenID')->on('nachrichtens')->onDelete('cascade');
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
        Schema::dropIfExists('nachrichten_studiengang');
    }
}
