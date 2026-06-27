<?php

namespace app\model\appstore;

use app\model\appstore\search\AppstoreMonitorSearch;
use core\base\BaseModel;

class AppstoreMonitor extends BaseModel
{
    use AppstoreMonitorSearch;

    protected $name = 'appstore_monitor';

    protected $autoWriteTimestamp = false;

    protected $type = [
        'add_time' => 'timestamp:Y-m-d H:i:s',
    ];
}
