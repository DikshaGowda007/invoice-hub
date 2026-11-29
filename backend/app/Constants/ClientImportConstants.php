<?php

namespace App\Constants;

class ClientImportConstants
{
    public const STATUS_PENDING = 'PENDING';

    public const STATUS_PROCESSING = 'PROCESSING';

    public const STATUS_COMPLETED = 'COMPLETED';

    public const STATUS_FAILED = 'FAILED';

    public const STORAGE_DISK = 'local';

    public const STORAGE_DIRECTORY = 'client-imports';

    public const REASON_MISSING_NAME = 'missing a client name';

    public const REASON_INVALID_EMAIL = 'invalid email address';

    public const REASON_DUPLICATE_EMAIL = 'duplicate email address';
}
