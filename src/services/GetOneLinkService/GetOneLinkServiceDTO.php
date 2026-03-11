<?php

declare(strict_types=1);

namespace app\services\GetOneLinkService;

use app\services\AbstractDTO;

class GetOneLinkServiceDTO extends AbstractDTO
{
    public function __construct(public readonly int $id)
    {
    }
}
