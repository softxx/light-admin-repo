<?php

namespace app\model\appstore\search;

use app\model\system\search\DynamicFilterSearchTrait;

trait AppstoreMonitorSearch
{
    use DynamicFilterSearchTrait;

    public function searchKeywordAttr($query, $value): void
    {
        $keyword = trim((string) $value);
        if ($keyword !== '') {
            $query->whereLike('udid|identity', $keyword);
        }
    }

    public function searchIdentityAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('identity', (string) $value);
        }
    }

    /**
     * 异常监控页动态过滤字段。
     */
    protected function getDynamicFilterFieldConfigs(): array
    {
        return [
            'keyword' => [
                'type' => 'text',
                'handler' => 'applyKeywordFilterCondition',
            ],
            'identity' => ['type' => 'select'],
        ];
    }

    protected function applyKeywordFilterCondition($query, array $filter): void
    {
        $operator = $filter['operator'] ?? '';
        $value = trim((string) ($filter['value'] ?? ''));

        if (in_array($operator, ['empty', 'not_empty'], true)) {
            $this->applyDynamicFilterOnField($query, 'udid', $operator, null, 'text');
            return;
        }

        if ($value === '') {
            return;
        }

        if (in_array($operator, ['contains', 'eq'], true)) {
            $query->whereLike('udid|identity', $value);
            return;
        }

        if (in_array($operator, ['not_contains', 'neq'], true)) {
            $likeValue = '%' . $value . '%';
            $query->where(function ($subQuery) use ($likeValue) {
                $subQuery->whereNotLike('udid', $likeValue)->whereNotLike('identity', $likeValue);
            });
        }
    }
}
