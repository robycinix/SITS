<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervento extends Model
{
    use HasFactory;

    protected $table = 'interventi';

    protected $fillable = [
        'famiglia_id',
        'user_id',
        'tipo_intervento',
        'note',
        'data_intervento',
        'costo',
    ];

    protected $casts = [
        'data_intervento' => 'date',
        'costo' => 'decimal:2',
    ];

    public function famiglia()
    {
        return $this->belongsTo(Famiglia::class);
    }

    public function operatore()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
