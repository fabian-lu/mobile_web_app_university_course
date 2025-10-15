<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePruefungsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pruefungs', function (Blueprint $table) {
            $table->bigIncrements('PruefungID');
            $table->date('Datum');
            $table->string('Uhrzeit');
            $table->date('Anmeldefrist_bis');
            $table->date('Abmeldefrist_bis');
            //Fremschlüssel und Integrität sicherstellen
            //-> der Fremdschlüssel wird in der Migration für Modul hinzugefügt
            // Aufgrund der Migration Reihenfolge für die 1-zu-1 Beziehung  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pruefungs');
    }
}
