<?php

declare(strict_types=1);

namespace app\services\GetOneLinkService;

use app\models\LinkAR;
use app\services\AbstractDTO;
use app\services\ServiceInterface;
use chillerlan\QRCode\QRCode;

/**
 * Сервис получения данных о ссылке
 */
class GetOneLinkService implements ServiceInterface
{
    private const string BASE_URL = 'http://localhost/r/';

    /**
     * @param AbstractDTO|GetOneLinkServiceDTO $dto
     * @return GetOneLinkServiceOutDTO
     */
    public function run(AbstractDTO|GetOneLinkServiceDTO $dto): GetOneLinkServiceOutDTO
    {
        $link = LinkAR::findOne(['id' => $dto->id]);
        $shortLinkString = self::BASE_URL . $link->short;

        $qrImageData = (new QRCode())->render($shortLinkString);

        return new GetOneLinkServiceOutDTO(
            shortLink: $shortLinkString,
            qrImage: $qrImageData,
        );
    }
}
