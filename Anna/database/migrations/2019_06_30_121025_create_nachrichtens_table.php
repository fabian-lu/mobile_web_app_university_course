<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNachrichtensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nachrichtens', function (Blueprint $table) {
            $table->bigIncrements('NachrichtenID');
            $table->boolean('CoronaJaNein');
            $table->date('Datum');
            $table->longText('Inhalt');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nachrichtens');
    }
}
