<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigurazioneComune extends Model
{
    use HasFactory;

    protected $table = 'configurazioni_comune';

    protected $fillable = [
        'comune_id',
        'chiave',
        'valore',
        'tipo',
    ];
}
