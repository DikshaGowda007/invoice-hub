<?php

namespace App\Jobs;

use App\Constants\ClientImportConstants;
use App\Modules\V1\Client\Helpers\ClientHelper;
use App\Repositories\V1\ClientImportRepository;
use App\Repositories\V1\ClientRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportClientsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;

    public function __construct(
        private readonly int $importId,
        private readonly string $storedPath,
        private readonly int $userId,
    ) {}

    public function handle(ClientImportRepository $clientImportRepository, ClientRepository $clientRepository, ClientHelper $clientHelper): void
    {
        $this->markProcessing($clientImportRepository, $clientHelper);

        $rows = $this->readRows();
        $result = $this->importRows($rows, $clientRepository, $clientHelper);

        $this->markCompleted($clientImportRepository, $clientHelper, count($rows), $result);
        $this->deleteStoredFile();
    }

    public function failed(?Throwable $exception): void
    {
        $this->markFailed(app(ClientImportRepository::class), app(ClientHelper::class));
        $this->deleteStoredFile();
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function readRows(): array
    {
        $handle = fopen($this->absolutePath(), 'r');
        $columns = $this->readHeaderColumns($handle);

        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            $rows[] = array_combine($columns, array_pad($line, count($columns), null));
        }

        fclose($handle);

        return $rows;
    }

    /**
     * @param  resource  $handle
     * @return array<int, string>
     */
    private function readHeaderColumns($handle): array
    {
        $header = fgetcsv($handle);

        return array_map(
            fn ($column) => strtolower(trim(str_replace("\u{FEFF}", '', $column))),
            $header ?: []
        );
    }

    /**
     * @param  array<int, array<string, string|null>>  $rows
     * @return array{success_count: int, errors: array<int, array{row: int, reason: string}>}
     */
    private function importRows(array $rows, ClientRepository $clientRepository, ClientHelper $clientHelper): array
    {
        $successCount = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $lineNumber = $index + 2;
            $client = $this->normalizeRow($row);
            $reason = $this->findRowError($client, $clientRepository);

            if ($reason !== null) {
                $errors[] = ['row' => $lineNumber, 'reason' => $reason];

                continue;
            }

            $clientRepository->insert($clientHelper->prepareImportClientDao($client, $this->userId));
            $successCount++;
        }

        return [
            'success_count' => $successCount,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<string, string|null>  $row
     */
    private function normalizeRow(array $row): Collection
    {
        $csvRow = collect($row);

        return collect([
            'name' => trim($csvRow->get('name') ?? ''),
            'email' => trim($csvRow->get('email') ?? '') ?: null,
            'phone' => trim($csvRow->get('phone') ?? '') ?: null,
            'address' => trim($csvRow->get('address') ?? '') ?: null,
            'notes' => trim($csvRow->get('notes') ?? '') ?: null,
        ]);
    }

    private function findRowError(Collection $client, ClientRepository $clientRepository): ?string
    {
        if ($client->get('name') === '') {
            return ClientImportConstants::REASON_MISSING_NAME;
        }

        $email = $client->get('email');

        if ($email === null) {
            return null;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ClientImportConstants::REASON_INVALID_EMAIL;
        }

        if ($clientRepository->findByUserIdAndEmail($this->userId, $email)->isNotEmpty()) {
            return ClientImportConstants::REASON_DUPLICATE_EMAIL;
        }

        return null;
    }

    private function markProcessing(ClientImportRepository $clientImportRepository, ClientHelper $clientHelper): void
    {
        $clientImportRepository->updateById(
            $this->importId,
            $clientHelper->prepareClientImportStatusDao(ClientImportConstants::STATUS_PROCESSING),
        );
    }

    /**
     * @param  array{success_count: int, errors: array<int, array{row: int, reason: string}>}  $result
     */
    private function markCompleted(ClientImportRepository $clientImportRepository, ClientHelper $clientHelper, int $totalRows, array $result): void
    {
        $clientImportRepository->updateById(
            $this->importId,
            $clientHelper->prepareClientImportResultDao(
                ClientImportConstants::STATUS_COMPLETED,
                $totalRows,
                $result['success_count'],
                $result['errors'],
            ),
        );
    }

    private function markFailed(ClientImportRepository $clientImportRepository, ClientHelper $clientHelper): void
    {
        $clientImportRepository->updateById(
            $this->importId,
            $clientHelper->prepareClientImportStatusDao(ClientImportConstants::STATUS_FAILED),
        );
    }

    private function deleteStoredFile(): void
    {
        Storage::disk(ClientImportConstants::STORAGE_DISK)->delete($this->storedPath);
    }

    private function absolutePath(): string
    {
        return Storage::disk(ClientImportConstants::STORAGE_DISK)->path($this->storedPath);
    }
}
