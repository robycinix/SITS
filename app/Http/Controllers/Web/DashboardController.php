<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Rione;
use App\Models\Intervento;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Dati demo per la dashboard
        $rioni = Rione::withCount('famiglie')->get();
        $interventi = Intervento::selectRaw('count(*) as count, tipo_intervento')
            ->groupBy('tipo_intervento')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'rioni_labels' => $rioni->pluck('nome'),
                'famiglie_count' => $rioni->pluck('famiglie_count'),
                'interventi_count' => $interventi->pluck('count'),
                'interventi_labels' => $interventi->pluck('tipo_intervento'),
            ]
        ]);
    }
}
