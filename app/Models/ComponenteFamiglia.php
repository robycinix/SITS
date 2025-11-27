<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComponenteFamiglia extends Model
{
    use HasFactory;

    protected $table = 'componenti_famiglia';

    protected $fillable = [
        'famiglia_id',
        'nome',
        'cognome',
        'codice_fiscale',
        'data_nascita',
        'relazione_parentela',
    ];

    protected $casts = [
        'data_nascita' => 'date',
    ];

    public function famiglia()
    {
        return $this->belongsTo(Famiglia::class);
    }
}
