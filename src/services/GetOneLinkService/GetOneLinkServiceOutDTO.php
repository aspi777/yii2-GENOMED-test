<?php

declare(strict_types=1);

namespace app\services\GetOneLinkService;

use app\services\AbstractDTO;

class GetOneLinkServiceOutDTO extends AbstractDTO
{
    public function __construct(
        public readonly string $shortLink,
        public readonly string $qrImage,
    ) {
    }
}
