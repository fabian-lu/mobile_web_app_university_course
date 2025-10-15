<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMensasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mensas', function (Blueprint $table) {
            $table->string('MensaName');
            $table->primary('MensaName');
            $table->string('Oeffnungszeit');
            //Fremschlüssel und Integrität sicherstellen
            $table->string('gebaeude_id');
            $table->foreign('gebaeude_id')->references('GebaeudeName')->on('gebaeudes')->onDelete('cascade');
        });

        Schema::table('gebaeudes', function (Blueprint $table) {
            $table->string('mensa_id')->nullable();
            $table->foreign('mensa_id')->references('MensaName')->on('mensas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mensas');
    }
}
