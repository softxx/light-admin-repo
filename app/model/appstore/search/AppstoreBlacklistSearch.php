<?php

namespace app\model\appstore\search;

use app\model\system\search\DynamicFilterSearchTrait;

trait AppstoreBlacklistSearch
{
    use DynamicFilterSearchTrait;

    public function searchKeywordAttr($query, $value): void
    {
        $keyword = trim((string) $value);
        if ($keyword !== '') {
            $query->whereLike('udid|remark', $keyword);
        }
    }

    /**
     * 黑名单页动态过滤字段。
     */
    protected function getDynamicFilterFieldConfigs(): array
    {
        return [
            'keyword' => [
                'type' => 'text',
                'handler' => 'applyKeywordFilterCondition',
            ],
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
            $query->whereLike('udid|remark', $value);
            return;
        }

        if (in_array($operator, ['not_contains', 'neq'], true)) {
            $likeValue = '%' . $value . '%';
            $query->where(function ($subQuery) use ($likeValue) {
                $subQuery->whereNotLike('udid', $likeValue)->whereNotLike('remark', $likeValue);
            });
        }
    }
}
