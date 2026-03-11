<?php

declare(strict_types=1);

namespace app\controllers;

use app\requests\RedirectRequest;
use app\responses\ValidationFailedResponse;
use app\services\RedirectService\RedirectService;
use yii\db\Exception;
use yii\web\Controller;
use yii\web\Response;

/**
 * Контролер перехода по ссылке
 */
class RedirectController extends Controller
{
    /**
     * @param RedirectService $redirectService
     * @return Response|ValidationFailedResponse
     * @throws Exception
     */
    public function actionRedirect(RedirectService $redirectService): Response|ValidationFailedResponse
    {
        $requestModel = new RedirectRequest();
        $requestModel->setAttributes($this->request->getQueryParams());
        $requestModel->remoteIP = $this->request->remoteIP;

        if (!$requestModel->validate()) {
            return new ValidationFailedResponse(['errors' => $requestModel->getFirstErrors()]);
        }

        $serviceDTO = $requestModel->getDTO();
        $sourceUrl = $redirectService->run($serviceDTO);

        return $this->redirect($sourceUrl);
    }
}
