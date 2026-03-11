<?php

declare(strict_types=1);

namespace app\controllers;

use app\requests\CreateLinkRequest;
use app\requests\LinkGetOneRequest;
use app\responses\SuccessResponse;
use app\responses\ValidationFailedResponse;
use app\services\CreateLinkService\CreateLinkService;
use app\services\GetOneLinkService\GetOneLinkService;
use yii\base\InvalidConfigException;
use yii\db\Exception;
use yii\rest\Controller;

/**
 * Контролер работы со ссылкой
 */
class LinkController extends Controller
{
    /**
     * @param CreateLinkService $service
     * @return ValidationFailedResponse|SuccessResponse
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function actionCreate(CreateLinkService $service): ValidationFailedResponse|SuccessResponse
    {
        $requestModel = new CreateLinkRequest();
        $requestModel->setAttributes($this->request->getBodyParams());

        if (!$requestModel->validate()) {
            return new ValidationFailedResponse($requestModel->getFirstErrors());
        }

        $serviceDTO = $requestModel->getDTO();
        $link = $service->run($serviceDTO);

        return new SuccessResponse(['id' => $link->id]);
    }

    /**
     * @param GetOneLinkService $service
     * @return ValidationFailedResponse|SuccessResponse
     */
    public function actionGetOne(GetOneLinkService $service): ValidationFailedResponse|SuccessResponse
    {
        $requestModel = new LinkGetOneRequest();
        $requestModel->setAttributes($this->request->getQueryParams());

        if (!$requestModel->validate()) {
            return new ValidationFailedResponse($requestModel->getFirstErrors());
        }

        $serviceDTO = $requestModel->getDTO();
        $result = $service->run($serviceDTO);

        return new SuccessResponse([
            'shortLink' => $result->shortLink,
            'qrImageData' => $result->qrImage,
        ]);
    }
}
