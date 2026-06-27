<?php

namespace app\adminapi\controller\appstore;

use app\service\appstore\AppstoreAdminService;
use core\base\BaseController;

class Card extends BaseController
{
    private AppstoreAdminService $service;

    public function __construct(AppstoreAdminService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function index(): void
    {
        $this->success($this->service->cardList());
    }

    public function generate(): void
    {
        $this->success($this->service->generateCards($this->request->param()), '生成成功');
    }

    public function update($id): void
    {
        $result = $this->service->updateCard((int) $id, $this->request->param());
        $result ? $this->success('更新成功') : $this->error('更新失败');
    }

    public function delete($id): void
    {
        $result = $this->service->deleteCard((int) $id);
        $result ? $this->success('删除成功') : $this->error('删除失败');
    }
}
