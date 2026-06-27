<?php

namespace app\adminapi\controller\appstore;

use app\service\appstore\AppstoreAdminService;
use core\base\BaseController;

class Setting extends BaseController
{
    private AppstoreAdminService $service;

    public function __construct(AppstoreAdminService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function index(): void
    {
        $this->success($this->service->settings());
    }

    public function update(): void
    {
        $this->success($this->service->saveSettings($this->request->param()), '保存成功');
    }
}
