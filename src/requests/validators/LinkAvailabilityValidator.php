<?php

declare(strict_types=1);

namespace app\requests\validators;

use yii\base\InvalidConfigException;
use yii\httpclient\Client;
use yii\httpclient\Exception;
use yii\validators\Validator;

/**
 * Проверка доступности ссылки
 */
class LinkAvailabilityValidator extends Validator
{
    /**
     * @param $model
     * @param $attribute
     * @return void
     * @throws InvalidConfigException
     * @throws Exception
     */
    public function validateAttribute($model, $attribute): void
    {
        $link = $model->$attribute;
        $client = new Client();
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl($link)
            ->send();

        if (!$response->isOk) {
            $this->addError($model, $attribute, 'Данный URL не доступен');
        }
    }
}
