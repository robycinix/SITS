<?php

namespace App\Domain\Services;

use App\Repositories\Contracts\FamigliaRepositoryInterface;

class AnalisiSocialeService
{
    protected $famigliaRepo;

    public function __construct(FamigliaRepositoryInterface $famigliaRepo)
    {
        $this->famigliaRepo = $famigliaRepo;
    }

    public function calcolaIndiceFragilita(int $famigliaId)
    {
        $famiglia = $this->famigliaRepo->find($famigliaId);

        $score = 0;

        // ISEE basso aumenta fragilità
        if ($famiglia->isee_corrente < 6000) {
            $score += 50;
        } elseif ($famiglia->isee_corrente < 12000) {
            $score += 20;
        }

        // Presenza di molti componenti
        if ($famiglia->componenti->count() > 4) {
            $score += 10;
        }

        // Interventi pregressi
        if ($famiglia->interventi->count() > 0) {
            $score += 5 * $famiglia->interventi->count();
        }

        return min($score, 100); // Max 100
    }
}
