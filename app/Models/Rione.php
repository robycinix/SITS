<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rione extends Model
{
    use HasFactory;

    protected $table = 'rioni';

    protected $fillable = [
        'nome',
        'codice_zona',
        'comune_id',
    ];

    public function famiglie()
    {
        return $this->hasMany(Famiglia::class);
    }
}
