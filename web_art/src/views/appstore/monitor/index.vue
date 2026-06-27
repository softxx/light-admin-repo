<template>
  <div class="art-full-height">
    <ArtSearchBar
      v-model="searchForm"
      :items="searchItems"
      :button-left-limit="0"
      :show-expand="false"
      @reset="handleReset"
      @search="handleSearch"
    />

    <ElCard class="art-table-card" style="margin-top: 12px">
      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElButton
            type="danger"
            :disabled="!hasSelection"
            :loading="batchDeleting"
            @click="handleBatchDelete"
            v-ripple
          >
            批量删除
          </ElButton>
        </template>
      </ArtTableHeader>

      <ArtTable
        ref="tableRef"
        :loading="loading"
        :data="data"
        :columns="columns"
        :pagination="pagination"
        rowKey="id"
        @selection-change="handleSelectionChange"
        @pagination:size-change="handleSizeChange"
        @pagination:current-change="handleCurrentChange"
      />
    </ElCard>
  </div>
</template>

<script setup lang="ts">
  import { ElMessageBox, ElTag } from 'element-plus'
  import ArtButtonTable from '@/components/core/forms/art-button-table/index.vue'
  import { useBatchDelete } from '@/hooks/core/useBatchDelete'
  import { useTable } from '@/hooks/core/useTable'
  import type { TableFilterFieldSchema, TableFilterFormModel, TableFilterGroup } from '@/types'
  import {
    fetchAppstoreMonitorToBlacklist,
    fetchDeleteAppstoreMonitor,
    fetchGetAppstoreMonitor
  } from '@/api/appstore'
  import {
    buildAppstoreFilterParams,
    createAppstoreSearchItems,
    createAppstoreSearchModel
  } from '../shared'

  defineOptions({ name: 'AppstoreMonitor' })

  type MonitorItem = Api.Appstore.MonitorItem

  const tableRef = ref()
  const searchForm = createAppstoreSearchModel()
  const selectedRows = ref<MonitorItem[]>([])

  const identityOptions = [
    { label: '添加者', value: '添加者' },
    { label: '破解者', value: '破解者' }
  ]

  const filterFields = computed<TableFilterFieldSchema[]>(() => [
    { label: '关键词', value: 'keyword', type: 'text', placeholder: 'UDID/身份' },
    {
      label: '身份',
      value: 'identity',
      type: 'select',
      options: identityOptions,
      placeholder: '请选择身份'
    }
  ])

  const searchItems = computed(() =>
    createAppstoreSearchItems(filterFields.value, handleAdvancedFilterApply)
  )

  const {
    columns,
    columnChecks,
    data,
    loading,
    pagination,
    getData,
    replaceSearchParams,
    resetSearchParams,
    handleSizeChange,
    handleCurrentChange,
    refreshData,
    refreshRemove
  } = useTable({
    core: {
      apiFn: fetchGetAppstoreMonitor,
      apiParams: { page: 1, pageSize: 20 },
      columnsFactory: () => [
        { type: 'selection' as const, width: 55, fixed: 'left' as const, disabled: true },
        { type: 'index', label: '序号', width: 70 },
        { prop: 'udid', label: 'UDID', minWidth: 240, showOverflowTooltip: true },
        {
          prop: 'identity',
          label: '身份',
          width: 100,
          formatter: (row: MonitorItem) =>
            h(
              ElTag,
              { type: row.identity === '破解者' ? 'danger' : 'warning' },
              () => row.identity || '-'
            )
        },
        { prop: 'count', label: '次数', width: 90 },
        { prop: 'add_time', label: '首次记录时间', minWidth: 160 },
        {
          prop: 'operation',
          label: '操作',
          width: 112,
          fixed: 'right',
          formatter: (row: MonitorItem) =>
            h('div', [
              h(ArtButtonTable, {
                icon: 'ri:forbid-2-line',
                tooltip: '拉黑',
                iconClass: 'bg-error/12 text-error',
                onClick: () => handleToBlacklist(row)
              }),
              h(ArtButtonTable, { type: 'delete', onClick: () => handleDelete(row) })
            ])
        }
      ]
    }
  })

  const { batchDeleting, hasSelection, handleSelectionChange, handleBatchDelete } =
    useBatchDelete<MonitorItem>({
      selectedRows,
      getLabel: (row) => row.udid || `ID ${row.id}`,
      deleteFn: (row) =>
        fetchDeleteAppstoreMonitor(row.id, {
          showSuccessMessage: false,
          showErrorMessage: false
        }),
      refreshFn: refreshRemove,
      clearSelection: () => tableRef.value?.elTableRef?.clearSelection?.()
    })

  const performSearch = (params: Partial<TableFilterFormModel>) => {
    replaceSearchParams(buildAppstoreFilterParams(params, filterFields.value))
    getData()
  }

  const handleSearch = (params: Record<string, any>) => {
    performSearch(params as TableFilterFormModel)
  }

  const handleAdvancedFilterApply = (advancedFilters: TableFilterGroup[]) => {
    performSearch({ quickFilter: searchForm.value.quickFilter, advancedFilters })
  }

  const handleReset = async () => {
    await resetSearchParams()
  }

  const handleToBlacklist = async (row: MonitorItem) => {
    await ElMessageBox.confirm(`确定将 UDID「${row.udid}」加入黑名单吗？`, '拉黑确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })
    await fetchAppstoreMonitorToBlacklist(row.id)
    await refreshRemove()
  }

  const handleDelete = async (row: MonitorItem) => {
    await ElMessageBox.confirm(`确定删除监控记录「${row.udid}」吗？`, '删除确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })
    await fetchDeleteAppstoreMonitor(row.id)
    await refreshRemove()
  }
</script>
