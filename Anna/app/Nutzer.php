<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Nutzer extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'MatrikelNr';
    public $incrementing = false;

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren

    public function studiengang() {
        return $this->belongsTo('App\Studiengang');
    }

    
    public function moduls() {
        return $this->belongsToMany('App\Modul', '', 'MatrNr', '');
    }
}
