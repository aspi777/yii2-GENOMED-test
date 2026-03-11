<?php

declare(strict_types=1);

namespace app\requests;

use app\requests\validators\LinkAvailabilityValidator;
use app\services\CreateLinkService\CreateLinkServiceDTO;

/**
 * Request создания короткой ссылки
 */
class CreateLinkRequest extends AbstractRequest
{
    public ?string $link = null;

    public function rules(): array
    {
        return [
            ['link', 'required'],
            ['link', 'string', 'min' => 10],
            ['link', 'url'],
            ['link', LinkAvailabilityValidator::class],
        ];
    }

    /**
     * @return CreateLinkServiceDTO
     */
    public function getDTO(): CreateLinkServiceDTO
    {
        return new CreateLinkServiceDTO(link: $this->link);
    }
}
