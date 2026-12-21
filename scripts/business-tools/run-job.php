<?php

declare(strict_types=1);

use App\Core\Environment;
use App\Core\Services\BusinessToolService;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

Environment::boot(dirname(__DIR__, 2));
(new BusinessToolService())->executeJob((string) ($argv[1] ?? ''));
