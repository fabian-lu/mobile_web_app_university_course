<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dozent extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'DozentID';
    
    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function moduls() {
        return $this->hasMany('App\Modul');
    }
}
