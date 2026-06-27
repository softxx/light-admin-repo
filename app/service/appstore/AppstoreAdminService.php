<?php

namespace app\service\appstore;

use app\model\appstore\AppstoreApp;
use app\model\appstore\AppstoreBlacklist;
use app\model\appstore\AppstoreCard;
use app\model\appstore\AppstoreMonitor;
use core\base\BaseService;
use core\exception\FailedException;

class AppstoreAdminService extends BaseService
{
    private AppstoreApp $appModel;
    private AppstoreCard $cardModel;
    private AppstoreBlacklist $blacklistModel;
    private AppstoreMonitor $monitorModel;
    private AppstoreService $coreService;

    public function __construct(
        AppstoreApp $appModel,
        AppstoreCard $cardModel,
        AppstoreBlacklist $blacklistModel,
        AppstoreMonitor $monitorModel,
        AppstoreService $coreService
    ) {
        $this->appModel = $appModel;
        $this->cardModel = $cardModel;
        $this->blacklistModel = $blacklistModel;
        $this->monitorModel = $monitorModel;
        $this->coreService = $coreService;
    }

    public function appList()
    {
        return $this->appModel->search()->order(['sort' => 'desc', 'id' => 'desc'])->paginate();
    }

    public function saveApp(array $data): int|bool
    {
        $data = $this->normalizeAppPayload($data);
        return $this->appModel->storeBy($data);
    }

    public function updateApp(int $id, array $data): bool
    {
        $this->appModel->findOrFail($id);
        $data = $this->normalizeAppPayload($data, false);
        return $this->appModel->updateBy($id, $data);
    }

    public function deleteApp(int $id): bool
    {
        $this->appModel->findOrFail($id);
        return (bool) $this->appModel->deleteBy($id);
    }

    public function changeAppStatus(int $id): bool
    {
        $this->appModel->findOrFail($id);
        return (bool) $this->appModel->disOrEnable($id);
    }

    public function cardList()
    {
        return $this->cardModel->search()->order('id', 'desc')->paginate();
    }

    public function updateCard(int $id, array $data): bool
    {
        $this->cardModel->findOrFail($id);
        // 后台“重置绑定”需要同时清空使用时间，否则旧激活时间会继续显示。
        $payload = array_pick('code,udid,status,card_type,use_time,end_time', $data);
        if (isset($payload['code'])) {
            $payload['code'] = strtoupper(trim((string) $payload['code']));
        }

        return $this->cardModel->updateBy($id, $payload);
    }

    public function deleteCard(int $id): bool
    {
        $this->cardModel->findOrFail($id);
        return (bool) $this->cardModel->deleteBy($id);
    }

    public function blacklistList()
    {
        return $this->blacklistModel->search()->order('id', 'desc')->paginate();
    }

    public function saveBlacklist(array $data): int|bool
    {
        $udid = trim((string) ($data['udid'] ?? ''));
        if ($udid === '') {
            throw new FailedException('UDID不能为空');
        }

        if ($this->blacklistModel->where('udid', $udid)->count()) {
            throw new FailedException('UDID已在黑名单中');
        }

        return $this->blacklistModel->storeBy([
            'udid' => $udid,
            'remark' => trim((string) ($data['remark'] ?? '')),
            'add_time' => time(),
        ]);
    }

    public function updateBlacklist(int $id, array $data): bool
    {
        $this->blacklistModel->findOrFail($id);
        return $this->blacklistModel->updateBy($id, array_pick('udid,remark', $data));
    }

    public function deleteBlacklist(int $id): bool
    {
        $this->blacklistModel->findOrFail($id);
        return (bool) $this->blacklistModel->deleteBy($id);
    }

    public function monitorList()
    {
        return $this->monitorModel->search()->order('id', 'desc')->paginate();
    }

    public function deleteMonitor(int $id): bool
    {
        $this->monitorModel->findOrFail($id);
        return (bool) $this->monitorModel->deleteBy($id);
    }

    public function monitorToBlacklist(int $id): bool
    {
        return $this->coreService->monitorToBlacklist($id);
    }

    public function settings(): array
    {
        return $this->coreService->getSettingMap();
    }

    public function saveSettings(array $payload): array
    {
        return $this->coreService->saveSettings($payload);
    }

    public function generateCards(array $payload): array
    {
        return $this->coreService->generateCards(
            (int) ($payload['count'] ?? 0),
            trim((string) ($payload['prefix'] ?? '')),
            (int) ($payload['card_type'] ?? AppstoreCard::TYPE_MONTH)
        );
    }

    private function normalizeAppPayload(array $data, bool $creating = true): array
    {
        $payload = array_pick(
            'category,name,version,icon_url,description,download_url,is_lanzou,tint_color,file_size,is_paid,remark,sort,status,version_time',
            $data
        );

        if ($creating) {
            foreach (['name', 'version', 'download_url'] as $field) {
                if (trim((string) ($payload[$field] ?? '')) === '') {
                    throw new FailedException('软件名称、版本号和安装包地址不能为空');
                }
            }
        }

        foreach (['is_lanzou', 'is_paid', 'status', 'sort', 'version_time'] as $field) {
            if (isset($payload[$field]) && $payload[$field] !== '') {
                $payload[$field] = (int) $payload[$field];
            }
        }

        if (!isset($payload['status']) && $creating) {
            $payload['status'] = 1;
        }

        return $payload;
    }
}
