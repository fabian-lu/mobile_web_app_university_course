<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAufzeichnungsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aufzeichnungs', function (Blueprint $table) {
            $table->bigIncrements('AufzeichnungID');
            $table->date('Uploaddatum');
            $table->string('Bezeichnung');
            $table->string('Link');
            //Fremschlüssel und Integrität sicherstellen
            $table->unsignedBigInteger('modul_id');
            $table->foreign('modul_id')->references('ModulID')->on('moduls')->onDelete('cascade');;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aufzeichnungs');
    }
}
