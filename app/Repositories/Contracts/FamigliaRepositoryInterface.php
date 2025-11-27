<?php

namespace App\Repositories\Contracts;

interface FamigliaRepositoryInterface
{
    public function allByComune(string $comuneId);
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function getStatisticheRione(int $rioneId);
}
