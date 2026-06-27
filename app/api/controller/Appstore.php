<?php

namespace app\api\controller;

use app\service\appstore\AppstoreService;
use core\base\BaseController;
use think\Response;

class Appstore extends BaseController
{
    private AppstoreService $service;

    public function __construct(AppstoreService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * 软件源公开入口，兼容旧系统 /appstore 的 GET 与 POST 调用方式。
     *
     * @return Response
     */
    public function index(): Response
    {
        $udid = trim((string) $this->request->param('udid', ''));
        $code = trim((string) $this->request->param('code', ''));

        if ($code !== '') {
            return json($this->service->activateCard($udid, $code), 200, [], [
                'json_encode_param' => JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
            ]);
        }

        $payload = $this->request->param('value');
        if ($payload === null) {
            $raw = json_decode((string) $this->request->getContent(), true);
            $payload = is_array($raw) ? ($raw['value'] ?? null) : null;
        }

        return json($this->service->buildPublicStore($udid, is_string($payload) ? $payload : null), 200, [], [
            'json_encode_param' => JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        ]);
    }

    /**
     * 旧前台 apiface 解锁校验兼容入口。
     *
     * @return Response
     */
    public function apiface(): Response
    {
        return json($this->service->checkUnlock(trim((string) $this->request->param('udid', ''))), 200, [], [
            'json_encode_param' => JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        ]);
    }
}
