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
          <ElButton type="primary" @click="generateVisible = true" v-ripple>生成卡密</ElButton>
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

    <ElDialog v-model="generateVisible" title="生成卡密" width="min(560px, calc(100vw - 24px))">
      <ElForm ref="generateFormRef" :model="generateForm" :rules="generateRules" label-width="92px">
        <ElFormItem label="数量" prop="count">
          <ElInputNumber v-model="generateForm.count" :min="1" :max="1000" class="w-full" />
        </ElFormItem>
        <ElFormItem label="前缀" prop="prefix">
          <ElInput v-model="generateForm.prefix" placeholder="可选，例如 VIP" />
        </ElFormItem>
        <ElFormItem label="类型" prop="card_type">
          <ElSelect v-model="generateForm.card_type" class="w-full">
            <ElOption
              v-for="item in cardTypeOptions"
              :key="item.value"
              :label="item.label"
              :value="item.value"
            />
          </ElSelect>
        </ElFormItem>
      </ElForm>

      <ElInput
        v-if="generatedCodes.length"
        :model-value="generatedCodes.join('\n')"
        type="textarea"
        :rows="8"
        readonly
      />

      <template #footer>
        <ElButton @click="generateVisible = false">关闭</ElButton>
        <ElButton type="primary" :loading="generating" @click="handleGenerate">生成</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { ElMessageBox, ElTag, type FormInstance, type FormRules } from 'element-plus'
  import ArtButtonTable from '@/components/core/forms/art-button-table/index.vue'
  import { useBatchDelete } from '@/hooks/core/useBatchDelete'
  import { useTable } from '@/hooks/core/useTable'
  import type { TableFilterFieldSchema, TableFilterFormModel, TableFilterGroup } from '@/types'
  import {
    fetchDeleteAppstoreCard,
    fetchGenerateAppstoreCards,
    fetchGetAppstoreCardList,
    fetchSaveAppstoreCard
  } from '@/api/appstore'
  import {
    buildAppstoreFilterParams,
    cardStatusOptions,
    cardTypeOptions,
    createAppstoreSearchItems,
    createAppstoreSearchModel
  } from '../shared'

  defineOptions({ name: 'AppstoreCard' })

  type CardItem = Api.Appstore.CardItem

  const tableRef = ref()
  const generateFormRef = ref<FormInstance>()
  const searchForm = createAppstoreSearchModel()
  const selectedRows = ref<CardItem[]>([])
  const generateVisible = ref(false)
  const generating = ref(false)
  const generatedCodes = ref<string[]>([])
  const generateForm = reactive<Api.Appstore.GenerateCardPayload>({
    count: 1,
    prefix: '',
    card_type: 1
  })

  const generateRules = reactive<FormRules>({
    count: [{ required: true, message: '请输入生成数量', trigger: 'blur' }]
  })

  const filterFields = computed<TableFilterFieldSchema[]>(() => [
    { label: '关键词', value: 'keyword', type: 'text', placeholder: '卡密或UDID' },
    {
      label: '卡密类型',
      value: 'card_type',
      type: 'select',
      options: cardTypeOptions,
      placeholder: '请选择卡密类型'
    },
    {
      label: '激活状态',
      value: 'status',
      type: 'select',
      options: cardStatusOptions,
      placeholder: '请选择状态'
    },
    {
      label: '生成时间',
      value: 'add_time',
      type: 'date',
      dateType: 'datetime',
      placeholder: '请选择生成时间'
    }
  ])

  const searchItems = computed(() =>
    createAppstoreSearchItems(filterFields.value, handleAdvancedFilterApply)
  )

  const typeLabel = (value: number | string) =>
    cardTypeOptions.find((item) => String(item.value) === String(value))?.label || value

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
    refreshCreate,
    refreshRemove
  } = useTable({
    core: {
      apiFn: fetchGetAppstoreCardList,
      apiParams: { page: 1, pageSize: 20 },
      columnsFactory: () => [
        { type: 'selection' as const, width: 55, fixed: 'left' as const, disabled: true },
        { type: 'index', label: '序号', width: 70 },
        { prop: 'code', label: '卡密', minWidth: 170 },
        { prop: 'udid', label: '绑定UDID', minWidth: 220, showOverflowTooltip: true },
        {
          prop: 'card_type',
          label: '类型',
          width: 90,
          formatter: (row: CardItem) => typeLabel(row.card_type)
        },
        {
          prop: 'status',
          label: '状态',
          width: 100,
          formatter: (row: CardItem) =>
            h(ElTag, { type: Number(row.status) === 1 ? 'success' : 'info' }, () =>
              Number(row.status) === 1 ? '已激活' : '未激活'
            )
        },
        { prop: 'add_time', label: '生成时间', minWidth: 160 },
        { prop: 'use_time', label: '使用时间', minWidth: 160 },
        { prop: 'end_time', label: '到期时间', minWidth: 160 },
        {
          prop: 'operation',
          label: '操作',
          width: 100,
          fixed: 'right',
          formatter: (row: CardItem) =>
            h('div', [
              h(ArtButtonTable, {
                type: 'edit',
                tooltip: '重置绑定',
                onClick: () => handleResetCard(row)
              }),
              h(ArtButtonTable, { type: 'delete', onClick: () => handleDelete(row) })
            ])
        }
      ]
    }
  })

  const { batchDeleting, hasSelection, handleSelectionChange, handleBatchDelete } =
    useBatchDelete<CardItem>({
      selectedRows,
      getLabel: (row) => row.code || `ID ${row.id}`,
      deleteFn: (row) =>
        fetchDeleteAppstoreCard(row.id, {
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

  const handleGenerate = async () => {
    await generateFormRef.value?.validate()
    generating.value = true
    try {
      const result = await fetchGenerateAppstoreCards(generateForm)
      generatedCodes.value = result.codes || []
      await refreshCreate()
    } finally {
      generating.value = false
    }
  }

  const handleResetCard = async (row: CardItem) => {
    await ElMessageBox.confirm(`确定将卡密「${row.code}」重置为未激活吗？`, '重置确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })

    await fetchSaveAppstoreCard({
      id: row.id,
      udid: '',
      status: 0,
      use_time: 0,
      end_time: 0
    } as any)
    await refreshData()
  }

  const handleDelete = async (row: CardItem) => {
    await ElMessageBox.confirm(`确定删除卡密「${row.code}」吗？`, '删除确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })
    await fetchDeleteAppstoreCard(row.id)
    await refreshRemove()
  }
</script>
