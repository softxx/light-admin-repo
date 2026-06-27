<?php

namespace app\model\appstore;

use app\model\appstore\search\AppstoreCardSearch;
use core\base\BaseModel;

class AppstoreCard extends BaseModel
{
    use AppstoreCardSearch;

    public const STATUS_UNUSED = 0;
    public const STATUS_USED = 1;

    public const TYPE_MONTH = 1;
    public const TYPE_QUARTER = 2;
    public const TYPE_YEAR = 3;

    protected $name = 'appstore_card';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'add_time' => 'timestamp:Y-m-d H:i:s',
        'use_time' => 'timestamp:Y-m-d H:i:s',
        'end_time' => 'timestamp:Y-m-d H:i:s',
    ];

    public static function durationDays(int $type): int
    {
        return match ($type) {
            self::TYPE_QUARTER => 90,
            self::TYPE_YEAR => 360,
            default => 30,
        };
    }
}
