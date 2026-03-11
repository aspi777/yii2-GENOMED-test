<?php

declare(strict_types=1);

namespace app\services\CreateLinkService;

use app\models\LinkAR;
use app\services\AbstractDTO;
use app\services\ServiceInterface;
use yii\db\Exception;

/**
 * Сервис формилования короткой ссылки
 */
class CreateLinkService implements ServiceInterface
{
    /**
     * @param AbstractDTO|CreateLinkServiceDTO $dto
     * @return LinkAR
     * @throws Exception
     */
    public function run(AbstractDTO|CreateLinkServiceDTO $dto): LinkAR
    {
        $link = new LinkAR();
        $link->source = $dto->link;
        $link->short = uniqid();
        $link->view_counter = 0;
        $link->save();

        return $link;
    }
}
