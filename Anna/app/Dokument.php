<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dokument extends Model
{
    //Primärschlüsselkonvention ändern 
    protected $primaryKey = 'DokumentID';

    //Entfernen der default created_at und updated_at "timestamp" spalten
    public $timestamps = false;

    //Relationships hinzufügen
    public function modul() {
        return $this->belongsTo('App\Modul');
    }
}
