<?php

declare(strict_types=1);

namespace app\services\CreateLinkService;

use app\services\AbstractDTO;

class CreateLinkServiceDTO extends AbstractDTO
{
    public function __construct(public readonly string $link)
    {
    }
}
