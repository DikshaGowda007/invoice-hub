<?php

namespace App\Modules\V1\Client\Bo\List;

class DetailsBo
{
    private ?string $text = null;

    private int $page = 1;

    private int $perPage = 20;

    private string $sortBy = 'created_at';

    private string $sortOrder = 'desc';

    public function toArray(): array
    {
        $collection = [
            'page' => $this->page,
            'per_page' => $this->perPage,
            'sort_by' => $this->sortBy,
            'sort_order' => $this->sortOrder,
        ];

        if (isset($this->text)) {
            $collection['text'] = $this->text;
        }

        return $collection;
    }

    /**
     * Get the value of text
     */
    public function getText(): ?string
    {
        return $this->text;
    }

    /**
     * Set the value of text
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }

    /**
     * Get the value of page
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * Set the value of page
     */
    public function setPage(int $page): self
    {
        $this->page = $page;

        return $this;
    }

    /**
     * Get the value of perPage
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * Set the value of perPage
     */
    public function setPerPage(int $perPage): self
    {
        $this->perPage = $perPage;

        return $this;
    }

    /**
     * Get the value of sortBy
     */
    public function getSortBy(): string
    {
        return $this->sortBy;
    }

    /**
     * Set the value of sortBy
     */
    public function setSortBy(string $sortBy): self
    {
        $this->sortBy = $sortBy;

        return $this;
    }

    /**
     * Get the value of sortOrder
     */
    public function getSortOrder(): string
    {
        return $this->sortOrder;
    }

    /**
     * Set the value of sortOrder
     */
    public function setSortOrder(string $sortOrder): self
    {
        $this->sortOrder = $sortOrder;

        return $this;
    }
}
