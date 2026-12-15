<?php

namespace App\Modules\V1\Client\Services\List;

use App\Http\Requests\V1\Client\List\DetailsRequest;
use App\Http\Services\AuthService;
use App\Models\Client;
use App\Modules\V1\Client\Bo\List\DetailsBo;
use App\Modules\V1\Client\Helpers\ClientHelper;
use App\Repositories\V1\ClientRepository;
use App\Utils\CommonUtils;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class DetailsService
{
    public function __construct(
        private ClientHelper $clientHelper,
        private readonly ClientRepository $clientRepository,
        private readonly AuthService $authService,
    ) {}

    public function prepareBo(DetailsRequest $detailsRequest): DetailsBo
    {
        return $this->clientHelper->prepareListClientBo($detailsRequest);
    }

    public function list(DetailsBo $detailsBo): array
    {
        $userId = $this->authService->getData()->get('userId');
        $clients = $this->clientRepository->findByUserIdWithFilters($userId, $this->prepareFilters($detailsBo));

        return CommonUtils::successDataResponse($this->formatResponse($clients, $detailsBo));
    }

    private function prepareFilters(DetailsBo $detailsBo): array
    {
        return [
            'text' => $detailsBo->getText(),
            'sort_by' => $detailsBo->getSortBy(),
            'sort_order' => $detailsBo->getSortOrder(),
        ];
    }

    private function formatResponse(EloquentCollection $clients, DetailsBo $detailsBo): array
    {
        $page = $detailsBo->getPage();
        $perPage = $detailsBo->getPerPage();
        $total = $clients->count();
        $paginated = $clients->forPage($page, $perPage)->values();

        return [
            'clients' => $paginated->map(fn (Client $client) => $this->formatClient(collect($client)))->values()->toArray(),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => (int) ceil($total / $perPage),
                'from' => $total > 0 ? ($page - 1) * $perPage + 1 : 0,
                'to' => min($page * $perPage, $total),
            ],
        ];
    }

    private function formatClient(Collection $client): array
    {
        return [
            'id' => $client->get('id'),
            'name' => $client->get('name'),
            'email' => $client->get('email'),
            'phone' => $client->get('phone'),
            'address' => $client->get('address'),
            'notes' => $client->get('notes'),
        ];
    }
}
