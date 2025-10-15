<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNutzersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nutzers', function (Blueprint $table) {
            $table->integer('MatrikelNr');
            $table->primary('MatrikelNr');
            $table->string('Nachname', 100);
            $table->string('Vorname', 100);
            $table->string('Email');
            $table->string('Passwort');
            //Fremschlüssel und Integrität sicherstellen
            $table->unsignedBigInteger('studiengang_id')->unique();
            $table->foreign('studiengang_id')->references('StudiengangID')->on('studiengangs')->onDelete('cascade');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nutzers');
    }
}
