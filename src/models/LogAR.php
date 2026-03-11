<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $link_id
 * @property string $request_ip
 * @property string $created_at
 */
class LogAR extends ActiveRecord
{
    /**
     * @return string
     */
    public static function tableName(): string
    {
        return '{{%link_logs}}';
    }
}
