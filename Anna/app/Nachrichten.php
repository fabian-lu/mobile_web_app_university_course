<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Nachrichten extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'NachrichtenID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationship definieren
    public function studiengangs() {
        return $this->belongsToMany('App\Studiengang');
    }
}
