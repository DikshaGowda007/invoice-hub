<?php

namespace App\Modules\V1\Client\Services\Import;

use App\Constants\ClientImportConstants;
use App\Http\Requests\V1\Client\Import\DetailsRequest;
use App\Http\Services\AuthService;
use App\Jobs\ImportClientsJob;
use App\Modules\V1\Client\Bo\Import\DetailsBo;
use App\Modules\V1\Client\Helpers\ClientHelper;
use App\Repositories\V1\ClientImportRepository;
use App\Utils\CommonUtils;
use Illuminate\Support\Collection;

class DetailsService
{
    public function __construct(
        private ClientHelper $clientHelper,
        private readonly ClientImportRepository $clientImportRepository,
        private readonly AuthService $authService,
    ) {}

    public function prepareBo(DetailsRequest $detailsRequest): DetailsBo
    {
        return $this->clientHelper->prepareImportClientBo($detailsRequest);
    }

    /**
     * @return array{import_id: int}
     */
    public function dispatch(DetailsBo $detailsBo): array
    {
        $userId = $this->authService->getData()->get('userId');

        $storedPath = $this->storeUploadedFile($detailsBo, $userId);
        $importId = $this->createPendingImport($userId)->get('id');

        ImportClientsJob::dispatch($importId, $storedPath, $userId);

        return CommonUtils::successDataResponse([
            'import_id' => $importId,
        ]);
    }

    private function storeUploadedFile(DetailsBo $detailsBo, int $userId): string
    {
        return $detailsBo->getFile()->store(
            ClientImportConstants::STORAGE_DIRECTORY."/{$userId}",
            ClientImportConstants::STORAGE_DISK,
        );
    }

    private function createPendingImport(int $userId): Collection
    {
        $clientImport = $this->clientImportRepository->insert(
            $this->clientHelper->prepareClientImportDao($userId, ClientImportConstants::STATUS_PENDING),
        );

        return collect($clientImport);
    }
}
