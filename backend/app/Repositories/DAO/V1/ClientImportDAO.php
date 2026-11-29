<?php

namespace App\Repositories\DAO\V1;

class ClientImportDAO
{
    private ?int $userId = null;

    private ?string $status = null;

    private ?int $totalRows = null;

    private ?int $successCount = null;

    private ?int $errorCount = null;

    private ?array $errors = null;

    public function toArray(): array
    {
        $collection = [];

        if (isset($this->userId)) {
            $collection['user_id'] = $this->userId;
        }
        if (isset($this->status)) {
            $collection['status'] = $this->status;
        }
        if (isset($this->totalRows)) {
            $collection['total_rows'] = $this->totalRows;
        }
        if (isset($this->successCount)) {
            $collection['success_count'] = $this->successCount;
        }
        if (isset($this->errorCount)) {
            $collection['error_count'] = $this->errorCount;
        }
        if (isset($this->errors)) {
            $collection['errors'] = $this->errors;
        }

        return $collection;
    }

    /**
     * Get the value of userId
     */
    public function getUserId(): ?int
    {
        return $this->userId;
    }

    /**
     * Set the value of userId
     */
    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    /**
     * Get the value of status
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * Set the value of status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get the value of totalRows
     */
    public function getTotalRows(): ?int
    {
        return $this->totalRows;
    }

    /**
     * Set the value of totalRows
     */
    public function setTotalRows(?int $totalRows): self
    {
        $this->totalRows = $totalRows;

        return $this;
    }

    /**
     * Get the value of successCount
     */
    public function getSuccessCount(): ?int
    {
        return $this->successCount;
    }

    /**
     * Set the value of successCount
     */
    public function setSuccessCount(?int $successCount): self
    {
        $this->successCount = $successCount;

        return $this;
    }

    /**
     * Get the value of errorCount
     */
    public function getErrorCount(): ?int
    {
        return $this->errorCount;
    }

    /**
     * Set the value of errorCount
     */
    public function setErrorCount(?int $errorCount): self
    {
        $this->errorCount = $errorCount;

        return $this;
    }

    /**
     * Get the value of errors
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * Set the value of errors
     */
    public function setErrors(?array $errors): self
    {
        $this->errors = $errors;

        return $this;
    }
}
