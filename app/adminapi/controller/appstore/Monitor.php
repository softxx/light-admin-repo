<?php

namespace app\adminapi\controller\appstore;

use app\service\appstore\AppstoreAdminService;
use core\base\BaseController;

class Monitor extends BaseController
{
    private AppstoreAdminService $service;

    public function __construct(AppstoreAdminService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function index(): void
    {
        $this->success($this->service->monitorList());
    }

    public function toBlacklist($id): void
    {
        $result = $this->service->monitorToBlacklist((int) $id);
        $result ? $this->success('拉黑成功') : $this->error('拉黑失败');
    }

    public function delete($id): void
    {
        $result = $this->service->deleteMonitor((int) $id);
        $result ? $this->success('删除成功') : $this->error('删除失败');
    }
}
