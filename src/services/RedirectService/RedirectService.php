<?php

declare(strict_types=1);

namespace app\services\RedirectService;

use app\models\LinkAR;
use app\models\LogAR;
use app\services\AbstractDTO;
use app\services\ServiceInterface;
use yii\db\Exception;

class RedirectService implements ServiceInterface
{
    /**
     * @param AbstractDTO|RedirectServiceDTO $dto
     * @return string
     * @throws Exception
     */
    public function run(AbstractDTO|RedirectServiceDTO $dto): string
    {
        $link = LinkAR::findOne(['short' => $dto->shortLink]);

        $log = new LogAR();
        $log->link_id = $link->id;
        $log->request_ip = $dto->remoteIP;
        $log->save();

        $link->updateCounters(['view_counter' => 1]);

        return $link->source;
    }
}
