<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Famiglia;
use App\Repositories\Contracts\FamigliaRepositoryInterface;
use App\Domain\Services\AnalisiSocialeService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Domain\Exports\FamigliaExport;

class FamigliaController extends Controller
{
    protected $repo;
    protected $analisiService;

    public function __construct(FamigliaRepositoryInterface $repo, AnalisiSocialeService $analisiService)
    {
        $this->repo = $repo;
        $this->analisiService = $analisiService;
    }

    public function index(Request $request)
    {
        $famiglie = $this->repo->allByComune(config('sits.current_municipality'));
        return Inertia::render('Famiglie/Index', ['famiglie' => $famiglie]);
    }

    public function show($id)
    {
        $famiglia = $this->repo->find($id);
        $indiceFragilita = $this->analisiService->calcolaIndiceFragilita($id);

        return Inertia::render('Famiglie/Show', [
            'famiglia' => $famiglia,
            'indice_fragilita' => $indiceFragilita
        ]);
    }

    public function pdf($id)
    {
        $famiglia = $this->repo->find($id);
        $pdf = Pdf::loadView('reports.scheda_famiglia', compact('famiglia'));
        return $pdf->download("famiglia_{$famiglia->codice_famiglia}.pdf");
    }

    public function export()
    {
        return Excel::download(new FamigliaExport, 'famiglie.xlsx');
    }
}
