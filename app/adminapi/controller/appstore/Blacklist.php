<?php

namespace app\adminapi\controller\appstore;

use app\service\appstore\AppstoreAdminService;
use core\base\BaseController;

class Blacklist extends BaseController
{
    private AppstoreAdminService $service;

    public function __construct(AppstoreAdminService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function index(): void
    {
        $this->success($this->service->blacklistList());
    }

    public function save(): void
    {
        $result = $this->service->saveBlacklist($this->request->param());
        $result ? $this->success('添加成功') : $this->error('添加失败');
    }

    public function update($id): void
    {
        $result = $this->service->updateBlacklist((int) $id, $this->request->param());
        $result ? $this->success('更新成功') : $this->error('更新失败');
    }

    public function delete($id): void
    {
        $result = $this->service->deleteBlacklist((int) $id);
        $result ? $this->success('删除成功') : $this->error('删除失败');
    }
}
