<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Gebaeude extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'GebaeudeName';
    public $incrementing = false;
    protected $keyType = 'string';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function raums() {
        return $this->hasMany('App\Raum');
    }

    public function mensa() {
        return $this->hasOne('App\Mensa');
    }
}
