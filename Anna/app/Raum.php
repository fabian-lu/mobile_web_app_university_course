<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Raum extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'RaumID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationship definieren 
    public function buchungs()
    {
        return $this->hasMany('App\Buchung');
    }

    public function pruefungs() {
        return $this->belongsToMany('App\Pruefung');
    }

    public function moduls()
    {
        return $this->hasMany('App\Modul');
    }

    public function gebaeude() {
        return $this->belongsTo('App\Gebaeude');
    }
}
