<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Studiengang extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'StudiengangID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function nachrichtens() {
        return $this->belongsToMany('App\Nachrichten');
    }

    public function nutzers() {
        return $this->hasMany('App\Nutzer');
    }

    public function moduls() {
        return $this->belongsToMany('App\Modul');
    }
}
