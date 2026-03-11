<?php

declare(strict_types=1);

namespace app\requests;

use app\models\LinkAR;
use app\services\GetOneLinkService\GetOneLinkServiceDTO;

/**
 * Получение данных о ссылке
 */
class LinkGetOneRequest extends AbstractRequest
{
    public ?int $id = null;

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            ['id', 'required'],
            ['id', 'integer'],
            [
                'id',
                'exist',
                'targetClass' => LinkAR::class,
                'targetAttribute' => 'id',
            ],
        ];
    }

    /**
     * @return GetOneLinkServiceDTO
     */
    public function getDTO(): GetOneLinkServiceDTO
    {
        return new GetOneLinkServiceDTO(id: $this->id);
    }
}
