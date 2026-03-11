<?php

declare(strict_types=1);

namespace api;

use ApiTester;
use app\models\LinkAR;
use app\models\LogAR;
use app\tests\fixtures\LinkFixture;

/**
 * API тест перехода по ссылке
 */
class RedirectCest
{
    /**
     * @return array[]
     */
    public function _fixtures(): array
    {
        return [
            'loans' => [
                'class' => LinkFixture::class,
            ],
        ];
    }

    /**
     * @param ApiTester $I
     * @return void
     */
    public function redirect(ApiTester $I): void
    {
        $I->wantTo('Проперка перехода по короткой ссылке');

        $linkId = 42;
        $remoteIP = '127.0.0.1';
        $I->setServerParameters([
            'REMOTE_ADDR' => $remoteIP,
            'SCRIPT_FILENAME' => '@frontend/web/index.php',
            'SCRIPT_NAME' => '/index.php'
        ]);

        $I->sendGet('r/69b11187ad5c6');

        $I->seeRecord(LogAR::class, [
            'link_id' => $linkId,
            'request_ip' => $remoteIP,
        ]);
        $I->seeRecord(LinkAR::class, [
            'id' => $linkId,
            'view_counter' => 1,
        ]);
    }
}
