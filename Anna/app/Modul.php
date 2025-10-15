<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'ModulID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function studiengangs() {
        return $this->belongsToMany('App\Studiengang');
    }

    public function nutzers() {
        return $this->belongsToMany('App\Nutzer', '', '', 'MatrNr');
    }

    public function dozent() {
        return $this->belongsTo('App\Dozent');
    }

    public function pruefung()
    {
        return $this->hasOne('App\Pruefung');
    }

    public function dokuments() {
        return $this->hasMany('App\Dokument');
    }

    public function raum() {
        return $this->belongsTo('App\Raum');
    }

    public function aufzeichnungs() {
        return $this->hasMany('App\Aufzeichnung');
    }

}
