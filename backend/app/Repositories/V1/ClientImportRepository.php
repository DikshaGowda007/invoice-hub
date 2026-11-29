<?php

namespace App\Repositories\V1;

use App\Models\ClientImport;
use App\Repositories\DAO\V1\ClientImportDAO;
use Illuminate\Database\Eloquent\Collection;

interface ClientImportRepository
{
    public function insert(ClientImportDAO $clientImportDao): ClientImport;

    public function findByIdAndUserId(int $id, int $userId): Collection;

    public function updateById(int $id, ClientImportDAO $clientImportDao): bool;
}
