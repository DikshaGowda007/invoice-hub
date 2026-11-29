<?php

namespace App\Modules\V1\Client\Services\ImportStatus;

use App\Exceptions\DataNotFoundException;
use App\Http\Services\AuthService;
use App\Repositories\V1\ClientImportRepository;
use App\Utils\CommonUtils;
use Illuminate\Support\Collection;

class DetailsService
{
    public function __construct(
        private readonly ClientImportRepository $clientImportRepository,
        private readonly AuthService $authService,
    ) {}

    public function status(int $id): array
    {
        $userId = $this->authService->getData()->get('userId');
        $clientImport = $this->findImportOrFail($id, $userId);

        return CommonUtils::successDataResponse([
            'import' => $this->formatImport($clientImport),
        ]);
    }

    private function findImportOrFail(int $id, int $userId): Collection
    {
        $clientImport = $this->clientImportRepository->findByIdAndUserId($id, $userId)->first();

        if (! $clientImport) {
            throw DataNotFoundException::withMessage('Import not found.');
        }

        return collect($clientImport);
    }

    private function formatImport(Collection $clientImport): array
    {
        return [
            'id' => $clientImport->get('id'),
            'status' => $clientImport->get('status'),
            'total_rows' => $clientImport->get('total_rows'),
            'success_count' => $clientImport->get('success_count'),
            'error_count' => $clientImport->get('error_count'),
            'errors' => $clientImport->get('errors'),
        ];
    }
}
