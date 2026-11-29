<?php

namespace App\Modules\V1\Client\Bo\Import;

use Illuminate\Http\UploadedFile;

class DetailsBo
{
    private UploadedFile $file;

    public function toArray(): array
    {
        $collection = [];

        if (isset($this->file)) {
            $collection['file'] = $this->file;
        }

        return $collection;
    }

    /**
     * Get the value of file
     */
    public function getFile(): UploadedFile
    {
        return $this->file;
    }

    /**
     * Set the value of file
     */
    public function setFile(UploadedFile $file): self
    {
        $this->file = $file;

        return $this;
    }
}
