<?php

namespace app\service\appstore;

use app\model\appstore\AppstoreApp;
use app\model\appstore\AppstoreBlacklist;
use app\model\appstore\AppstoreCard;
use app\model\appstore\AppstoreCardBatch;
use app\model\appstore\AppstoreMonitor;
use app\model\appstore\AppstoreSetting;
use core\base\BaseService;
use core\exception\FailedException;

class AppstoreService extends BaseService
{
    private AppstoreApp $appModel;
    private AppstoreCard $cardModel;
    private AppstoreBlacklist $blacklistModel;
    private AppstoreMonitor $monitorModel;
    private AppstoreSetting $settingModel;

    public function __construct(
        AppstoreApp $appModel,
        AppstoreCard $cardModel,
        AppstoreBlacklist $blacklistModel,
        AppstoreMonitor $monitorModel,
        AppstoreSetting $settingModel
    ) {
        $this->appModel = $appModel;
        $this->cardModel = $cardModel;
        $this->blacklistModel = $blacklistModel;
        $this->monitorModel = $monitorModel;
        $this->settingModel = $settingModel;
    }

    /**
     * 构建旧软件源客户端可识别的 /appstore 响应。
     *
     * @param string $udid 当前设备 UDID
     * @param string|null $encodedMonitorValue 旧客户端 POST 的 base64(添加者|破解者)
     * @return array
     */
    public function buildPublicStore(string $udid = '', ?string $encodedMonitorValue = null): array
    {
        $settings = $this->getSettingMap();
        $this->captureMonitorValue($encodedMonitorValue, $settings);

        if ($udid !== '' && $this->isBlacklisted($udid)) {
            return $this->blacklistedPayload($udid);
        }

        $hasActiveCard = $udid !== '' && $this->hasActiveCard($udid);
        $apps = $this->appModel
            ->where('status', 1)
            ->order(['sort' => 'desc', 'id' => 'desc'])
            ->select();

        $data = [];
        foreach ($apps as $index => $app) {
            $isPaid = (int) $app->is_paid === 1;
            $downloadUrl = $isPaid && !$hasActiveCard ? '' : (string) $app->download_url;

            $data[$index] = [
                'name' => (string) $app->name,
                'type' => $this->normalizeLegacyCategory((string) $app->category),
                'version' => (string) $app->version,
                'versionDate' => date('Y-m-d\TH:i:s\+08:00', $this->resolveVersionTimestamp($app)),
                'versionDescription' => str_replace('\\n', "\n", (string) $app->description),
                'lock' => (string) (int) $app->is_paid,
                'downloadURL' => $downloadUrl,
                'isLanZouCloud' => (string) (int) $app->is_lanzou,
                'iconURL' => (string) $app->icon_url,
                'tintColor' => (string) $app->tint_color,
                'size' => (string) $app->file_size,
            ];
        }

        return [
            'name' => $settings['name'] ?? '',
            'message' => $settings['message'] ?? '',
            'identifier' => $settings['identifier'] ?? '',
            'sourceURL' => $settings['sourceURL'] ?? '',
            'sourceicon' => $settings['sourceicon'] ?? '',
            'payURL' => $settings['payURL'] ?? '',
            'unlockURL' => $settings['unlockURL'] ?? '',
            'apps' => $data,
        ];
    }

    /**
     * 使用卡密解锁当前 UDID。
     *
     * 旧系统只允许卡密首次绑定一个 UDID，已使用卡密再次提交仍返回已使用。
     *
     * @param string $udid
     * @param string $code
     * @return array{code:int,msg:string}
     */
    public function activateCard(string $udid, string $code): array
    {
        $udid = trim($udid);
        $code = strtoupper(trim($code));

        if ($udid === '') {
            return ['code' => 0, 'msg' => '请上传参数UDID'];
        }

        if ($code === '') {
            return ['code' => 0, 'msg' => '解锁码不存在'];
        }

        return $this->transaction(function () use ($udid, $code) {
            $card = $this->cardModel->where('code', $code)->lock(true)->find();
            if (!$card) {
                return ['code' => 0, 'msg' => '解锁码不存在'];
            }

            if ((int) $card->status === AppstoreCard::STATUS_USED) {
                return ['code' => 0, 'msg' => '解锁码已使用'];
            }

            $useTime = time();
            $endTime = $useTime + AppstoreCard::durationDays((int) $card->card_type) * 86400;
            $card->save([
                'udid' => $udid,
                'use_time' => $useTime,
                'end_time' => $endTime,
                'status' => AppstoreCard::STATUS_USED,
            ]);

            return ['code' => 0, 'msg' => 'ok，解锁成功'];
        });
    }

    /**
     * 兼容旧前台解锁校验接口。
     *
     * @param string $udid
     * @return array{msg:string}
     */
    public function checkUnlock(string $udid): array
    {
        if ($udid === '') {
            return ['msg' => '未获取设备udid'];
        }

        return ['msg' => $this->hasActiveCard($udid) ? 'ok' : '未查到解锁记录'];
    }

    /**
     * 获取配置键值。
     *
     * @return array<string,string>
     */
    public function getSettingMap(): array
    {
        $rows = $this->settingModel->select();
        $settings = [];
        foreach ($rows as $row) {
            $settings[(string) $row->name] = (string) $row->value;
        }

        return $settings;
    }

    /**
     * 保存软件源配置。
     *
     * @param array<string,mixed> $payload
     * @return array<string,string>
     */
    public function saveSettings(array $payload): array
    {
        $allowed = [
            'name',
            'message',
            'identifier',
            'sourceURL',
            'sourceicon',
            'payURL',
            'unlockURL',
            'opencry',
            'openblack',
            'openblack2',
        ];

        $now = time();
        foreach ($allowed as $name) {
            if (!array_key_exists($name, $payload)) {
                continue;
            }

            $value = is_bool($payload[$name]) ? (int) $payload[$name] : (string) $payload[$name];
            $exists = $this->settingModel->where('name', $name)->find();
            if ($exists) {
                $exists->save(['value' => (string) $value, 'update_time' => $now]);
                continue;
            }

            $this->settingModel->create([
                'name' => $name,
                'title' => $name,
                'value' => (string) $value,
                'type' => in_array($name, ['opencry', 'openblack', 'openblack2'], true) ? 'switch' : 'string',
                'create_time' => $now,
                'update_time' => $now,
            ]);
        }

        return $this->getSettingMap();
    }

    /**
     * 批量生成卡密并记录批次。
     *
     * @param int $count
     * @param string $prefix
     * @param int $cardType
     * @return array{batch_id:int,codes:array}
     */
    public function generateCards(int $count, string $prefix = '', int $cardType = AppstoreCard::TYPE_MONTH): array
    {
        if ($count <= 0) {
            throw new FailedException('数量需大于0');
        }

        if ($count > 1000) {
            throw new FailedException('单次最多生成1000张卡密');
        }

        if (!in_array($cardType, [AppstoreCard::TYPE_MONTH, AppstoreCard::TYPE_QUARTER, AppstoreCard::TYPE_YEAR], true)) {
            throw new FailedException('卡密类型错误');
        }

        return $this->transaction(function () use ($count, $prefix, $cardType) {
            $now = time();
            $codes = [];
            $rows = [];
            for ($index = 1; $index <= $count; $index++) {
                $code = $this->makeUniqueCardCode($prefix);
                $codes[] = $code;
                $rows[] = [
                    'code' => $code,
                    'udid' => '',
                    'status' => AppstoreCard::STATUS_UNUSED,
                    'card_type' => $cardType,
                    'add_time' => $now,
                    'use_time' => 0,
                    'end_time' => 0,
                ];
            }

            $this->cardModel->insertAll($rows);
            $batch = AppstoreCardBatch::create([
                'prefix' => $prefix,
                'card_type' => $cardType,
                'count' => $count,
                'codes' => implode("\n", $codes),
                'create_time' => $now,
            ]);

            return [
                'batch_id' => (int) $batch->id,
                'codes' => $codes,
            ];
        });
    }

    /**
     * 监控记录转入黑名单。
     *
     * @param int $id
     * @return bool
     */
    public function monitorToBlacklist(int $id): bool
    {
        return $this->transaction(function () use ($id) {
            $monitor = $this->monitorModel->findOrFail($id);
            $this->addBlacklist((string) $monitor->udid, '监控转入');
            $monitor->delete();
            return true;
        });
    }

    private function hasActiveCard(string $udid): bool
    {
        return $this->cardModel
            ->where('udid', $udid)
            ->where('status', AppstoreCard::STATUS_USED)
            ->where('end_time', '>', time())
            ->count() > 0;
    }

    private function isBlacklisted(string $udid): bool
    {
        return $this->blacklistModel->where('udid', $udid)->count() > 0;
    }

    private function captureMonitorValue(?string $encodedMonitorValue, array $settings): void
    {
        if (!$encodedMonitorValue) {
            return;
        }

        $decoded = base64_decode($encodedMonitorValue, true);
        if ($decoded === false || $decoded === '') {
            return;
        }

        [$creator, $cracker] = array_pad(explode('|', $decoded), 2, '');
        $this->handleObservedUdid(trim($creator), '添加者', ($settings['openblack'] ?? '0') === '1');
        $this->handleObservedUdid(trim($cracker), '破解者', ($settings['openblack2'] ?? '0') === '1');
    }

    private function handleObservedUdid(string $udid, string $identity, bool $autoBlacklist): void
    {
        if (!$this->isValidLegacyUdid($udid)) {
            return;
        }

        if ($autoBlacklist) {
            $this->addBlacklist($udid, '自动拉黑' . $identity);
            $this->monitorModel->where('udid', $udid)->delete();
            return;
        }

        if ($this->isBlacklisted($udid)) {
            return;
        }

        $monitor = $this->monitorModel->where('udid', $udid)->find();
        if ($monitor) {
            $monitor->save(['count' => (int) $monitor->count + 1]);
            return;
        }

        $this->monitorModel->create([
            'udid' => $udid,
            'identity' => $identity,
            'count' => 1,
            'add_time' => time(),
        ]);
    }

    private function addBlacklist(string $udid, string $remark = ''): void
    {
        if ($udid === '' || $this->isBlacklisted($udid)) {
            return;
        }

        $this->blacklistModel->create([
            'udid' => $udid,
            'remark' => $remark,
            'add_time' => time(),
        ]);
    }

    private function isValidLegacyUdid(string $udid): bool
    {
        $length = strlen($udid);
        return $length === 25 || $length === 40;
    }

    private function normalizeLegacyCategory(string $category): string|int
    {
        return $category === 'default' ? 0 : $category;
    }

    /**
     * 公开接口需要时间戳格式化；模型读取 update_time 时会按 type 转成日期字符串。
     */
    private function resolveVersionTimestamp(AppstoreApp $app): int
    {
        $versionTime = (int) $app->getData('version_time');
        if ($versionTime > 0) {
            return $versionTime;
        }

        $updateTime = (int) $app->getData('update_time');
        return $updateTime > 0 ? $updateTime : time();
    }

    private function blacklistedPayload(string $udid): array
    {
        return [
            'name' => '已被源主拉黑',
            'message' => '你已被源主拉黑！',
            'identifier' => '长按此处删除软件源',
            'payURL' => '',
            'unlockURL' => '',
            'apps' => [
                [
                    'name' => '你已被源主拉黑！',
                    'version' => '1.0',
                    'type' => '1.0',
                    'versionDate' => '2021-01-24',
                    'versionDescription' => '你已被源主拉黑！',
                    'lock' => '1',
                    'downloadURL' => '',
                    'isLanZouCloud' => '0',
                    'tintColor' => '',
                    'size' => '123973140.48',
                ],
            ],
        ];
    }

    private function makeUniqueCardCode(string $prefix): string
    {
        $prefix = strtoupper(trim($prefix));
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = $prefix . strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
            if (!$this->cardModel->where('code', $code)->count()) {
                return $code;
            }
        }

        throw new FailedException('卡密生成失败，请重试');
    }
}
