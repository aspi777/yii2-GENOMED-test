<?php

declare(strict_types=1);

use app\services\CreateLinkService\CreateLinkService;
use app\services\GetOneLinkService\GetOneLinkService;
use app\services\RedirectService\RedirectService;

return [
    'definitions' => [
        CreateLinkService::class => [],
        GetOneLinkService::class => [],
        RedirectService::class => [],
    ],
];
