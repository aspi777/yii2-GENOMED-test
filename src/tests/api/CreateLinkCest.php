<?php

declare(strict_types=1);

namespace api;

use ApiTester;
use app\models\LinkAR;

/**
 * API тест создания короткой ссылки
 */
class CreateLinkCest
{
    /**
     * @param ApiTester $I
     * @return void
     */
    public function createLink(ApiTester $I): void
    {
        $I->wantTo('Проверка создания короткой ссылки');

        $sourceUrl = 'https://google.com';
        $I->sendPost('/links', ['link' => $sourceUrl]);

        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseMatchesJsonType([
            'result' => 'boolean',
            'id' => 'integer',
        ]);
        $I->seeResponseContainsJson([
            'result' => true,
        ]);
        $I->seeRecord(LinkAR::class, [
            'source' => $sourceUrl,
        ]);
    }
}
