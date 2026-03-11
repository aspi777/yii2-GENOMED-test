<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель Link
 *
 * @property int $id
 * @property string $source
 * @property string $short
 * @property integer $view_counter
 */
class LinkAR extends ActiveRecord
{
    /**
     * @return string
     */
    public static function tableName(): string
    {
        return '{{%links}}';
    }
}
