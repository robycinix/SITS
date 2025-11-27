<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Famiglia extends Model
{
    use HasFactory;

    protected $table = 'famiglie';

    protected $fillable = [
        'codice_famiglia',
        'cognome_riferimento',
        'rione_id',
        'indirizzo',
        'isee_corrente',
        'stato_sociale',
    ];

    public function rione()
    {
        return $this->belongsTo(Rione::class);
    }

    public function componenti()
    {
        return $this->hasMany(ComponenteFamiglia::class);
    }

    public function interventi()
    {
        return $this->hasMany(Intervento::class);
    }
}
