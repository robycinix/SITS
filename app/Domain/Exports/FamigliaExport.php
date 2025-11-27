<?php

namespace App\Domain\Exports;

use App\Models\Famiglia;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FamigliaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Famiglia::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Codice Famiglia',
            'Cognome Riferimento',
            'Rione ID',
            'Indirizzo',
            'ISEE',
            'Stato',
            'Creato il',
            'Aggiornato il',
        ];
    }
}
