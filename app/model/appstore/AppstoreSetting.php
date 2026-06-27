<?php

namespace app\model\appstore;

use core\base\BaseModel;

class AppstoreSetting extends BaseModel
{
    protected $name = 'appstore_setting';

    protected $autoWriteTimestamp = true;

    protected $createTime = 'create_time';

    protected $updateTime = 'update_time';
}
