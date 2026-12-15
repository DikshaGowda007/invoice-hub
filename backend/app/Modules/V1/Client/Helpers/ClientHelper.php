<?php

namespace App\Modules\V1\Client\Helpers;

use App\Http\Requests\V1\Client\Add\DetailsRequest as AddDetailsRequest;
use App\Http\Requests\V1\Client\Edit\DetailsRequest as EditDetailsRequest;
use App\Http\Requests\V1\Client\Import\DetailsRequest as ImportDetailsRequest;
use App\Http\Requests\V1\Client\List\DetailsRequest as ListDetailsRequest;
use App\Modules\V1\Client\Bo\Add\DetailsBo as AddDetailsBo;
use App\Modules\V1\Client\Bo\Edit\DetailsBo as EditDetailsBo;
use App\Modules\V1\Client\Bo\Import\DetailsBo as ImportDetailsBo;
use App\Modules\V1\Client\Bo\List\DetailsBo as ListDetailsBo;
use App\Repositories\DAO\V1\ClientDAO;
use App\Repositories\DAO\V1\ClientImportDAO;
use Illuminate\Support\Collection;

class ClientHelper
{
    public function prepareAddClientBo(AddDetailsRequest $addDetailsRequest): AddDetailsBo
    {
        $addDetailsBo = new AddDetailsBo;

        $addDetailsBo->setName($addDetailsRequest->input('name'));

        if ($addDetailsRequest->has('email')) {
            $addDetailsBo->setEmail($addDetailsRequest->input('email'));
        }
        if ($addDetailsRequest->has('phone')) {
            $addDetailsBo->setPhone($addDetailsRequest->input('phone'));
        }
        if ($addDetailsRequest->has('address')) {
            $addDetailsBo->setAddress($addDetailsRequest->input('address'));
        }
        if ($addDetailsRequest->has('notes')) {
            $addDetailsBo->setNotes($addDetailsRequest->input('notes'));
        }

        return $addDetailsBo;
    }

    public function prepareEditClientBo(EditDetailsRequest $editDetailsRequest): EditDetailsBo
    {
        $editDetailsBo = new EditDetailsBo;

        $editDetailsBo->setId((int) $editDetailsRequest->input('id'));
        $editDetailsBo->setName($editDetailsRequest->input('name'));

        if ($editDetailsRequest->has('email')) {
            $editDetailsBo->setEmail($editDetailsRequest->input('email'));
        }
        if ($editDetailsRequest->has('phone')) {
            $editDetailsBo->setPhone($editDetailsRequest->input('phone'));
        }
        if ($editDetailsRequest->has('address')) {
            $editDetailsBo->setAddress($editDetailsRequest->input('address'));
        }
        if ($editDetailsRequest->has('notes')) {
            $editDetailsBo->setNotes($editDetailsRequest->input('notes'));
        }

        return $editDetailsBo;
    }

    public function prepareImportClientBo(ImportDetailsRequest $importDetailsRequest): ImportDetailsBo
    {
        $importDetailsBo = new ImportDetailsBo;

        $importDetailsBo->setFile($importDetailsRequest->file('file'));

        return $importDetailsBo;
    }

    public function prepareListClientBo(ListDetailsRequest $listDetailsRequest): ListDetailsBo
    {
        $listDetailsBo = new ListDetailsBo;

        if ($listDetailsRequest->has('text')) {
            $listDetailsBo->setText($listDetailsRequest->input('text'));
        }
        if ($listDetailsRequest->input('page') !== null) {
            $listDetailsBo->setPage((int) $listDetailsRequest->input('page'));
        }
        if ($listDetailsRequest->input('per_page') !== null) {
            $listDetailsBo->setPerPage((int) $listDetailsRequest->input('per_page'));
        }
        if ($listDetailsRequest->input('sort_by') !== null) {
            $listDetailsBo->setSortBy($listDetailsRequest->input('sort_by'));
        }
        if ($listDetailsRequest->input('sort_order') !== null) {
            $listDetailsBo->setSortOrder($listDetailsRequest->input('sort_order'));
        }

        return $listDetailsBo;
    }

    public function prepareAddClientDao(AddDetailsBo $addDetailsBo, int $userId): ClientDAO
    {
        $clientDao = new ClientDAO;

        $clientDao->setUserId($userId);
        $clientDao->setName($addDetailsBo->getName());
        $clientDao->setEmail($addDetailsBo->getEmail());
        $clientDao->setPhone($addDetailsBo->getPhone());
        $clientDao->setAddress($addDetailsBo->getAddress());
        $clientDao->setNotes($addDetailsBo->getNotes());

        return $clientDao;
    }

    public function prepareEditClientDao(EditDetailsBo $editDetailsBo): ClientDAO
    {
        $clientDao = new ClientDAO;

        $clientDao->setName($editDetailsBo->getName());
        $clientDao->setEmail($editDetailsBo->getEmail());
        $clientDao->setPhone($editDetailsBo->getPhone());
        $clientDao->setAddress($editDetailsBo->getAddress());
        $clientDao->setNotes($editDetailsBo->getNotes());

        return $clientDao;
    }

    public function prepareImportClientDao(Collection $client, int $userId): ClientDAO
    {
        $clientDao = new ClientDAO;

        $clientDao->setUserId($userId);
        $clientDao->setName($client->get('name'));
        $clientDao->setEmail($client->get('email'));
        $clientDao->setPhone($client->get('phone'));
        $clientDao->setAddress($client->get('address'));
        $clientDao->setNotes($client->get('notes'));

        return $clientDao;
    }

    public function prepareClientImportDao(int $userId, string $status): ClientImportDAO
    {
        $clientImportDao = new ClientImportDAO;

        $clientImportDao->setUserId($userId);
        $clientImportDao->setStatus($status);

        return $clientImportDao;
    }

    public function prepareClientImportStatusDao(string $status): ClientImportDAO
    {
        $clientImportDao = new ClientImportDAO;

        $clientImportDao->setStatus($status);

        return $clientImportDao;
    }

    public function prepareClientImportResultDao(string $status, int $totalRows, int $successCount, array $errors): ClientImportDAO
    {
        $clientImportDao = new ClientImportDAO;

        $clientImportDao->setStatus($status);
        $clientImportDao->setTotalRows($totalRows);
        $clientImportDao->setSuccessCount($successCount);
        $clientImportDao->setErrorCount(count($errors));
        $clientImportDao->setErrors($errors);

        return $clientImportDao;
    }
}
