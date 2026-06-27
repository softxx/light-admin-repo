<?php

namespace app\model\appstore;

use app\model\appstore\search\AppstoreAppSearch;
use core\base\BaseModel;

class AppstoreApp extends BaseModel
{
    use AppstoreAppSearch;

    protected $name = 'appstore_app';

    protected $autoWriteTimestamp = true;

    protected $createTime = 'create_time';

    protected $updateTime = 'update_time';

    protected $type = [
        'create_time' => 'timestamp:Y-m-d H:i:s',
        'update_time' => 'timestamp:Y-m-d H:i:s',
    ];
}
