<?php

declare(strict_types=1);

namespace api;

use ApiTester;
use app\tests\fixtures\LinkFixture;

/**
 * API тест получения данных о ссылке
 */
class GetOneLinkCest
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
    public function getOneLink(ApiTester $I): void
    {
        $I->wantTo('Получить информацию о ссылке');

        $linkId = 42;
        $I->sendGet('/links/' . $linkId);

        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseMatchesJsonType([
            'result' => 'boolean',
            'shortLink' => 'string',
            'qrImageData' => 'string',
        ]);
        $I->seeResponseContainsJson([
            'shortLink' => 'http://localhost/r/69b11187ad5c6',
        ]);
    }
}
