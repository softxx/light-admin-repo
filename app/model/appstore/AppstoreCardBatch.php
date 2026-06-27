<?php

namespace app\model\appstore;

use core\base\BaseModel;

class AppstoreCardBatch extends BaseModel
{
    protected $name = 'appstore_card_batch';

    protected $autoWriteTimestamp = true;

    protected $createTime = 'create_time';

    protected $updateTime = false;

    protected $type = [
        'create_time' => 'timestamp:Y-m-d H:i:s',
    ];
}
