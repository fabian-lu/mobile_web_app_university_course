<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Aufzeichnung extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'AufzeichnungID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function modul() {
        return $this->belongsTo('App\Modul');
    }
}
