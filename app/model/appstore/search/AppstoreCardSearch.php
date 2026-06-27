<?php

namespace app\model\appstore\search;

use app\model\system\search\DynamicFilterSearchTrait;

trait AppstoreCardSearch
{
    use DynamicFilterSearchTrait;

    public function searchKeywordAttr($query, $value): void
    {
        $keyword = trim((string) $value);
        if ($keyword !== '') {
            $query->whereLike('code|udid', $keyword);
        }
    }

    public function searchCardTypeAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('card_type', (int) $value);
        }
    }

    public function searchStatusAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('status', (int) $value);
        }
    }

    public function searchAddTimeAttr($query, $value): void
    {
        if (is_array($value)) {
            $query->whereTime('add_time', 'between', between_time($value));
        }
    }

    /**
     * 卡密列表页动态过滤字段，限定在卡密和激活状态相关列。
     */
    protected function getDynamicFilterFieldConfigs(): array
    {
        return [
            'keyword' => [
                'type' => 'text',
                'handler' => 'applyKeywordFilterCondition',
            ],
            'card_type' => ['type' => 'select'],
            'status' => ['type' => 'select'],
            'add_time' => ['type' => 'date'],
        ];
    }

    protected function applyKeywordFilterCondition($query, array $filter): void
    {
        $operator = $filter['operator'] ?? '';
        $value = trim((string) ($filter['value'] ?? ''));

        if (in_array($operator, ['empty', 'not_empty'], true)) {
            $this->applyDynamicFilterOnField($query, 'code', $operator, null, 'text');
            return;
        }

        if ($value === '') {
            return;
        }

        if (in_array($operator, ['contains', 'eq'], true)) {
            $query->whereLike('code|udid', $value);
            return;
        }

        if (in_array($operator, ['not_contains', 'neq'], true)) {
            $likeValue = '%' . $value . '%';
            $query->where(function ($subQuery) use ($likeValue) {
                $subQuery->whereNotLike('code', $likeValue)->whereNotLike('udid', $likeValue);
            });
        }
    }
}
