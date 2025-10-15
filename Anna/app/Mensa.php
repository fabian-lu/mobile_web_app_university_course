<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Mensa extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'MensaName';
    public $incrementing = false;
    protected $keyType = 'string';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships definieren
    public function gebaeude() {
        return $this->belongsTo('App\Gebaeude');
    }
}
