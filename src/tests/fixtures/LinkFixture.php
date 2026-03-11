<?php

declare(strict_types=1);

namespace app\tests\fixtures;

use app\models\LinkAR;
use yii\test\ActiveFixture;

class LinkFixture extends ActiveFixture
{
    public $modelClass = LinkAR::class;

    public $dataFile = '@app/tests/fixtures/data/links.php';
}
