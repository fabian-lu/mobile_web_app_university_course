<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGebaeudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gebaeudes', function (Blueprint $table) {
            $table->string('GebaeudeName');
            $table->primary('GebaeudeName');
            $table->string('Laengengrad');
            $table->string('Breitengrad');
            $table->longText('Lagebeschreibung');
            //Fremschlüssel und Integrität sicherstellen
            //-> der Fremdschlüssel wird in der Migration für Mensa hinzugefügt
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
        Schema::dropIfExists('gebaeudes');
    }
}
