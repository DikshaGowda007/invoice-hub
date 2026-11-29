<?php

namespace App\Repositories\MySql\V1;

use App\Models\ClientImport;
use App\Repositories\DAO\V1\ClientImportDAO;
use App\Repositories\V1\ClientImportRepository;
use Illuminate\Database\Eloquent\Collection;

class ClientImportRepositoryImpl implements ClientImportRepository
{
    public function insert(ClientImportDAO $clientImportDao): ClientImport
    {
        return ClientImport::create($clientImportDao->toArray());
    }

    public function findByIdAndUserId(int $id, int $userId): Collection
    {
        return ClientImport::where('id', $id)
            ->where('user_id', $userId)
            ->get();
    }

    public function updateById(int $id, ClientImportDAO $clientImportDao): bool
    {
        return ClientImport::where('id', $id)->update($clientImportDao->toArray());
    }
}
