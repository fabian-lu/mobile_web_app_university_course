<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('moduls', function (Blueprint $table) {
            $table->bigIncrements('ModulID');
            $table->string('Name');
            $table->string('Uhrzeit');
            $table->string('Wochentag');
            $table->string('CT');
            //Fremschlüssel und Integrität sicherstellen
            $table->unsignedBigInteger('dozent_id');
            $table->foreign('dozent_id')->references('DozentID')->on('dozents')->onDelete('cascade');

            $table->unsignedBigInteger('pruefung_id');
            $table->foreign('pruefung_id')->references('PruefungID')->on('pruefungs')->onDelete('cascade');

            $table->string('raum_id');
            $table->foreign('raum_id')->references('RaumBezeichnung')->on('raums')->onDelete('cascade');


        });

        Schema::table('pruefungs', function (Blueprint $table) {
            $table->unsignedBigInteger('modul_id');
            $table->foreign('modul_id')->references('ModulID')->on('moduls')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('moduls');
    }
}
