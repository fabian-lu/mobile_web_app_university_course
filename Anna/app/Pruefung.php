<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pruefung extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'PruefungID';   
    
    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function raums() {
        return $this->belongsToMany('App\Raum');
    }

    public function modul()
    {
        return $this->belongsTo('App\Modul');
    }
}
