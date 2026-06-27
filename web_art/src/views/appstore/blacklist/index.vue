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
          <ElButton type="primary" @click="openDialog()" v-ripple>新增黑名单</ElButton>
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

    <ElDialog
      v-model="dialogVisible"
      :title="form.id ? '编辑黑名单' : '新增黑名单'"
      width="min(620px, calc(100vw - 24px))"
      align-center
      @closed="resetForm"
    >
      <ElForm ref="formRef" :model="form" :rules="rules" label-width="88px">
        <ElFormItem label="UDID" prop="udid">
          <ElInput v-model="form.udid" placeholder="请输入需要拦截的设备 UDID" />
        </ElFormItem>
        <ElFormItem label="备注" prop="remark">
          <ElInput v-model="form.remark" type="textarea" :rows="3" placeholder="请输入备注" />
        </ElFormItem>
      </ElForm>

      <template #footer>
        <ElButton @click="dialogVisible = false">取消</ElButton>
        <ElButton type="primary" :loading="submitting" @click="handleSubmit">保存</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
  import ArtButtonTable from '@/components/core/forms/art-button-table/index.vue'
  import { useBatchDelete } from '@/hooks/core/useBatchDelete'
  import { useTable } from '@/hooks/core/useTable'
  import type { TableFilterFieldSchema, TableFilterFormModel, TableFilterGroup } from '@/types'
  import {
    fetchDeleteAppstoreBlacklist,
    fetchGetAppstoreBlacklist,
    fetchSaveAppstoreBlacklist
  } from '@/api/appstore'
  import {
    buildAppstoreFilterParams,
    createAppstoreSearchItems,
    createAppstoreSearchModel
  } from '../shared'

  defineOptions({ name: 'AppstoreBlacklist' })

  type BlacklistItem = Api.Appstore.BlacklistItem

  const tableRef = ref()
  const formRef = ref<FormInstance>()
  const searchForm = createAppstoreSearchModel()
  const selectedRows = ref<BlacklistItem[]>([])
  const dialogVisible = ref(false)
  const submitting = ref(false)

  const defaultForm = (): Api.Appstore.BlacklistPayload => ({
    id: undefined,
    udid: '',
    remark: ''
  })

  const form = reactive<Api.Appstore.BlacklistPayload>(defaultForm())

  const rules = reactive<FormRules>({
    udid: [{ required: true, message: '请输入 UDID', trigger: 'blur' }]
  })

  const filterFields = computed<TableFilterFieldSchema[]>(() => [
    { label: '关键词', value: 'keyword', type: 'text', placeholder: 'UDID/备注' }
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
    refreshCreate,
    refreshUpdate,
    refreshRemove
  } = useTable({
    core: {
      apiFn: fetchGetAppstoreBlacklist,
      apiParams: { page: 1, pageSize: 20 },
      columnsFactory: () => [
        { type: 'selection' as const, width: 55, fixed: 'left' as const, disabled: true },
        { type: 'index', label: '序号', width: 70 },
        { prop: 'udid', label: 'UDID', minWidth: 240, showOverflowTooltip: true },
        { prop: 'remark', label: '备注', minWidth: 220, showOverflowTooltip: true },
        { prop: 'add_time', label: '添加时间', minWidth: 160 },
        {
          prop: 'operation',
          label: '操作',
          width: 100,
          fixed: 'right',
          formatter: (row: BlacklistItem) =>
            h('div', [
              h(ArtButtonTable, { type: 'edit', onClick: () => openDialog(row) }),
              h(ArtButtonTable, { type: 'delete', onClick: () => handleDelete(row) })
            ])
        }
      ]
    }
  })

  const { batchDeleting, hasSelection, handleSelectionChange, handleBatchDelete } =
    useBatchDelete<BlacklistItem>({
      selectedRows,
      getLabel: (row) => row.udid || `ID ${row.id}`,
      deleteFn: (row) =>
        fetchDeleteAppstoreBlacklist(row.id, {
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

  const resetForm = () => {
    Object.assign(form, defaultForm())
    formRef.value?.clearValidate()
  }

  const openDialog = (row?: BlacklistItem) => {
    resetForm()
    if (row) {
      Object.assign(form, row)
    }
    dialogVisible.value = true
  }

  const handleSubmit = async () => {
    await formRef.value?.validate()
    submitting.value = true
    try {
      await fetchSaveAppstoreBlacklist(form)
      dialogVisible.value = false
      form.id ? await refreshUpdate() : await refreshCreate()
    } finally {
      submitting.value = false
    }
  }

  const handleDelete = async (row: BlacklistItem) => {
    await ElMessageBox.confirm(`确定移除 UDID「${row.udid}」吗？`, '删除确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })
    await fetchDeleteAppstoreBlacklist(row.id)
    await refreshRemove()
  }
</script>
