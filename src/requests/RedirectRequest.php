<?php

declare(strict_types=1);

namespace app\requests;

use app\models\LinkAR;
use app\services\RedirectService\RedirectServiceDTO;

class RedirectRequest extends AbstractRequest
{
    public ?string $shortLink = null;
    public ?string $remoteIP = null;

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            [['shortLink', 'remoteIP'], 'required'],
            [['shortLink', 'remoteIP'], 'string'],
            [
                'shortLink',
                'exist',
                'targetClass' => LinkAR::class,
                'targetAttribute' => 'short',
            ],
        ];
    }

    /**
     * @return RedirectServiceDTO
     */
    public function getDTO(): RedirectServiceDTO
    {
        return new RedirectServiceDTO(
            shortLink: $this->shortLink,
            remoteIP: $this->remoteIP,
        );
    }
}
