<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Buchung extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'BuchungID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationship definieren
    public function raum()
    {
        return $this->belongsTo('App\Raum');
    }
}
