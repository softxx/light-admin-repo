import { markRaw, ref } from 'vue'
import { TableAdvancedFilter, TableQuickFilter } from '@/components/business/table-filters'
import type { TableFilterFieldSchema, TableFilterFormModel, TableFilterGroup } from '@/types'
import { buildDynamicTableFilterParams, createTableFilterFormModel } from '@/utils/table/filter'

export const quickFilterRenderer = markRaw(TableQuickFilter)
export const advancedFilterRenderer = markRaw(TableAdvancedFilter)

export const appstoreCategoryOptions = [
  { label: '默认', value: 'default' },
  { label: '应用', value: '1' },
  { label: '游戏', value: '2' },
  { label: '影音', value: '3' },
  { label: '工具', value: '4' },
  { label: '插件', value: '5' }
]

export const paidOptions = [
  { label: '免费', value: 0 },
  { label: '付费', value: 1 }
]

export const enableOptions = [
  { label: '启用', value: 1 },
  { label: '禁用', value: 2 }
]

export const cardTypeOptions = [
  { label: '月卡', value: 1 },
  { label: '季卡', value: 2 },
  { label: '年卡', value: 3 }
]

export const cardStatusOptions = [
  { label: '未激活', value: 0 },
  { label: '已激活', value: 1 }
]

export function createAppstoreSearchModel() {
  return ref<TableFilterFormModel>(createTableFilterFormModel())
}

export function createAppstoreSearchItems(
  fields: TableFilterFieldSchema[],
  onApply: (advancedFilters: TableFilterGroup[]) => void
) {
  return [
    {
      label: '快捷过滤',
      labelWidth: '84px',
      key: 'quickFilter',
      span: 12,
      render: quickFilterRenderer,
      props: {
        fields
      }
    },
    {
      label: '高级过滤',
      labelWidth: '84px',
      key: 'advancedFilters',
      span: 6,
      render: advancedFilterRenderer,
      props: {
        fields,
        onApply
      }
    }
  ]
}

export function buildAppstoreFilterParams(
  payload: Partial<TableFilterFormModel>,
  fields: TableFilterFieldSchema[]
) {
  return buildDynamicTableFilterParams(payload, fields)
}
