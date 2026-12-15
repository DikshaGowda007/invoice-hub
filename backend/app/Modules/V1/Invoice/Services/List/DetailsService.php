<?php

namespace App\Modules\V1\Invoice\Services\List;

use App\Http\Requests\V1\Invoice\List\DetailsRequest;
use App\Http\Services\AuthService;
use App\Models\Invoice;
use App\Modules\V1\Invoice\Bo\List\DetailsBo;
use App\Modules\V1\Invoice\Helpers\InvoiceHelper;
use App\Repositories\V1\InvoiceRepository;
use App\Utils\CommonUtils;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class DetailsService
{
    public function __construct(
        private InvoiceHelper $invoiceHelper,
        private readonly InvoiceRepository $invoiceRepository,
        private readonly AuthService $authService,
    ) {}

    public function prepareBo(DetailsRequest $detailsRequest): DetailsBo
    {
        return $this->invoiceHelper->prepareListBo($detailsRequest);
    }

    public function list(DetailsBo $detailsBo): array
    {
        $userId = $this->authService->getData()->get('userId');
        $invoices = $this->invoiceRepository->findByUserIdWithFilters($userId, $this->prepareFilters($detailsBo));

        return CommonUtils::successDataResponse($this->formatResponse($invoices, $detailsBo));
    }

    private function prepareFilters(DetailsBo $detailsBo): array
    {
        return [
            'text' => $detailsBo->getText(),
            'status' => $detailsBo->getStatus(),
            'due_from' => $detailsBo->getDueFrom(),
            'due_to' => $detailsBo->getDueTo(),
            'sort_by' => $detailsBo->getSortBy(),
            'sort_order' => $detailsBo->getSortOrder(),
        ];
    }

    private function formatResponse(EloquentCollection $invoices, DetailsBo $detailsBo): array
    {
        $page = $detailsBo->getPage();
        $perPage = $detailsBo->getPerPage();
        $total = $invoices->count();
        $paginated = $invoices->forPage($page, $perPage)->values();

        return [
            'invoices' => $paginated->map(fn (Invoice $invoice) => $this->formatInvoice(collect($invoice)))->values()->toArray(),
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

    private function formatInvoice(Collection $invoice): array
    {
        $client = collect($invoice->get('client'));

        return [
            'id' => $invoice->get('id'),
            'client_id' => $invoice->get('client_id'),
            'client_name' => $client->get('name'),
            'invoice_number' => $invoice->get('invoice_number'),
            'status' => $invoice->get('status'),
            'issue_date' => $invoice->get('issue_date'),
            'due_date' => $invoice->get('due_date'),
            'total' => $invoice->get('total'),
        ];
    }
}
