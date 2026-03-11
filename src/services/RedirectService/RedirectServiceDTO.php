<?php

declare(strict_types=1);

namespace app\services\RedirectService;

use app\services\AbstractDTO;

class RedirectServiceDTO extends AbstractDTO
{
    public function __construct(
        public readonly string $shortLink,
        public readonly string $remoteIP,
    ) {
    }
}
