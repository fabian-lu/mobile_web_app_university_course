<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudiengangsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studiengangs', function (Blueprint $table) {
            $table->bigIncrements('StudiengangID');
            $table->string('Ansprechpartner');
            $table->string('ModulkatalogLink');
            $table->string('PruefungsordnungLink');
            $table->string('Fakultaetname');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('studiengangs');
    }
}
