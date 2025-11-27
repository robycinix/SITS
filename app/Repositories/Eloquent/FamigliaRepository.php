<?php

namespace App\Repositories\Eloquent;

use App\Models\Famiglia;
use App\Repositories\Contracts\FamigliaRepositoryInterface;

class FamigliaRepository implements FamigliaRepositoryInterface
{
    public function allByComune(string $comuneId)
    {
        return Famiglia::whereHas('rione', function ($query) use ($comuneId) {
            $query->where('comune_id', $comuneId);
        })->with('rione')->get();
    }

    public function find(int $id)
    {
        return Famiglia::with(['componenti', 'interventi', 'rione'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Famiglia::create($data);
    }

    public function update(int $id, array $data)
    {
        $famiglia = Famiglia::findOrFail($id);
        $famiglia->update($data);
        return $famiglia;
    }

    public function getStatisticheRione(int $rioneId)
    {
        return Famiglia::where('rione_id', $rioneId)
            ->selectRaw('count(*) as total, avg(isee_corrente) as avg_isee')
            ->first();
    }
}
