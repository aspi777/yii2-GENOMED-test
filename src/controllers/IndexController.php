<?php

declare(strict_types=1);

namespace app\controllers;

use yii\web\Controller;

class IndexController extends Controller
{
    /**
     * Action страницы с формой создания ссылки
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }
}
