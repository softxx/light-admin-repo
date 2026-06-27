<?php

namespace app\model\appstore\search;

use app\model\system\search\DynamicFilterSearchTrait;

trait AppstoreAppSearch
{
    use DynamicFilterSearchTrait;

    public function searchKeywordAttr($query, $value): void
    {
        $keyword = trim((string) $value);
        if ($keyword !== '') {
            $query->whereLike('name|version|description|remark', $keyword);
        }
    }

    public function searchCategoryAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('category', (string) $value);
        }
    }

    public function searchIsPaidAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('is_paid', (int) $value);
        }
    }

    public function searchStatusAttr($query, $value): void
    {
        if ((string) $value !== '') {
            $query->where('status', (int) $value);
        }
    }

    /**
     * 软件列表页快捷/高级过滤字段。
     *
     * 这里保留旧系统字段名的筛选语义，避免前端动态过滤直接暴露不受控列名。
     */
    protected function getDynamicFilterFieldConfigs(): array
    {
        return [
            'keyword' => [
                'type' => 'text',
                'handler' => 'applyKeywordFilterCondition',
            ],
            'category' => ['type' => 'select'],
            'is_paid' => ['type' => 'select'],
            'status' => ['type' => 'select'],
        ];
    }

    protected function applyKeywordFilterCondition($query, array $filter): void
    {
        $operator = $filter['operator'] ?? '';
        $value = trim((string) ($filter['value'] ?? ''));

        if (in_array($operator, ['empty', 'not_empty'], true)) {
            $this->applyDynamicFilterOnField($query, 'name', $operator, null, 'text');
            return;
        }

        if ($value === '') {
            return;
        }

        if (in_array($operator, ['contains', 'eq'], true)) {
            $query->whereLike('name|version|description|remark', $value);
            return;
        }

        if (in_array($operator, ['not_contains', 'neq'], true)) {
            $likeValue = '%' . $value . '%';
            $query->where(function ($subQuery) use ($likeValue) {
                $subQuery
                    ->whereNotLike('name', $likeValue)
                    ->whereNotLike('version', $likeValue)
                    ->whereNotLike('description', $likeValue)
                    ->whereNotLike('remark', $likeValue);
            });
        }
    }
}
