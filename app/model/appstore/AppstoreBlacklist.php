<?php

namespace app\model\appstore;

use app\model\appstore\search\AppstoreBlacklistSearch;
use core\base\BaseModel;

class AppstoreBlacklist extends BaseModel
{
    use AppstoreBlacklistSearch;

    protected $name = 'appstore_blacklist';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'add_time' => 'timestamp:Y-m-d H:i:s',
    ];
}
