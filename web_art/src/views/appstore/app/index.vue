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
          <ElButton type="primary" @click="openDialog()" v-ripple>新增软件</ElButton>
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
      :title="form.id ? '编辑软件' : '新增软件'"
      width="min(860px, calc(100vw - 24px))"
      align-center
      @closed="resetForm"
    >
      <ElForm ref="formRef" :model="form" :rules="rules" label-width="104px">
        <ElRow :gutter="16">
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="应用名称" prop="name">
              <ElInput v-model="form.name" placeholder="请输入应用名称" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="版本号" prop="version">
              <ElInput v-model="form.version" placeholder="请输入版本号" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="分类" prop="category">
              <ElSelect v-model="form.category" class="w-full">
                <ElOption
                  v-for="item in appstoreCategoryOptions"
                  :key="item.value"
                  :label="item.label"
                  :value="item.value"
                />
              </ElSelect>
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="排序" prop="sort">
              <ElInputNumber v-model="form.sort" class="w-full" :min="0" :max="999999" />
            </ElFormItem>
          </ElCol>
          <ElCol :span="24">
            <ElFormItem label="图标" prop="icon_url">
              <div class="appstore-form-media">
                <BackendImageUpload v-model="form.icon_url" :round="false" />
                <ElInput v-model="form.icon_url" placeholder="也可以直接填写图片地址" />
              </div>
            </ElFormItem>
          </ElCol>
          <ElCol :span="24">
            <ElFormItem label="安装包地址" prop="download_url">
              <ElInput v-model="form.download_url" placeholder="请输入 ipa 或下载地址" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="蓝奏云" prop="is_lanzou">
              <ElSwitch v-model="form.is_lanzou" :active-value="1" :inactive-value="0" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="付费解锁" prop="is_paid">
              <ElSwitch v-model="form.is_paid" :active-value="1" :inactive-value="0" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="状态" prop="status">
              <ElSwitch v-model="form.status" :active-value="1" :inactive-value="2" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="按钮颜色" prop="tint_color">
              <ElInput v-model="form.tint_color" placeholder="例如 018084 或 #018084" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="12">
            <ElFormItem label="文件大小" prop="file_size">
              <ElInput v-model="form.file_size" placeholder="旧接口原样输出，例如 123973140.48" />
            </ElFormItem>
          </ElCol>
          <ElCol :span="24">
            <ElFormItem label="软件说明" prop="description">
              <ElInput
                v-model="form.description"
                type="textarea"
                :rows="4"
                placeholder="支持换行说明"
              />
            </ElFormItem>
          </ElCol>
          <ElCol :span="24">
            <ElFormItem label="备注" prop="remark">
              <ElInput v-model="form.remark" placeholder="仅后台备注" />
            </ElFormItem>
          </ElCol>
        </ElRow>
      </ElForm>

      <template #footer>
        <ElButton @click="dialogVisible = false">取消</ElButton>
        <ElButton type="primary" :loading="submitting" @click="handleSubmit">保存</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { ElImage, ElMessageBox, ElTag, type FormInstance, type FormRules } from 'element-plus'
  import BackendImageUpload from '@/components/business/backend-image-upload/index.vue'
  import ArtButtonTable from '@/components/core/forms/art-button-table/index.vue'
  import { useBatchDelete } from '@/hooks/core/useBatchDelete'
  import { useTable } from '@/hooks/core/useTable'
  import type { TableFilterFieldSchema, TableFilterFormModel, TableFilterGroup } from '@/types'
  import {
    fetchChangeAppstoreAppStatus,
    fetchDeleteAppstoreApp,
    fetchGetAppstoreAppList,
    fetchSaveAppstoreApp
  } from '@/api/appstore'
  import {
    appstoreCategoryOptions,
    buildAppstoreFilterParams,
    createAppstoreSearchItems,
    createAppstoreSearchModel,
    enableOptions,
    paidOptions
  } from '../shared'

  defineOptions({ name: 'AppstoreApp' })

  type AppItem = Api.Appstore.AppItem

  const tableRef = ref()
  const formRef = ref<FormInstance>()
  const dialogVisible = ref(false)
  const submitting = ref(false)
  const selectedRows = ref<AppItem[]>([])
  const searchForm = createAppstoreSearchModel()

  const defaultForm = (): Api.Appstore.AppPayload => ({
    id: undefined,
    category: 'default',
    name: '',
    version: '',
    icon_url: '',
    description: '',
    download_url: '',
    is_lanzou: 0,
    tint_color: '',
    file_size: '',
    is_paid: 0,
    remark: '',
    sort: 0,
    status: 1
  })

  const form = reactive<Api.Appstore.AppPayload>(defaultForm())

  const rules = reactive<FormRules>({
    name: [{ required: true, message: '请输入应用名称', trigger: 'blur' }],
    version: [{ required: true, message: '请输入版本号', trigger: 'blur' }],
    download_url: [{ required: true, message: '请输入安装包地址', trigger: 'blur' }]
  })

  const filterFields = computed<TableFilterFieldSchema[]>(() => [
    { label: '关键词', value: 'keyword', type: 'text', placeholder: '名称/版本/说明/备注' },
    {
      label: '分类',
      value: 'category',
      type: 'select',
      options: appstoreCategoryOptions,
      placeholder: '请选择分类'
    },
    {
      label: '付费',
      value: 'is_paid',
      type: 'select',
      options: paidOptions,
      placeholder: '请选择付费状态'
    },
    {
      label: '状态',
      value: 'status',
      type: 'select',
      options: enableOptions,
      placeholder: '请选择状态'
    }
  ])

  const searchItems = computed(() =>
    createAppstoreSearchItems(filterFields.value, handleAdvancedFilterApply)
  )

  const renderIcon = (row: AppItem) =>
    row.icon_url
      ? h(ElImage, {
          class: 'appstore-app-icon',
          src: row.icon_url,
          fit: 'cover',
          previewSrcList: [row.icon_url],
          previewTeleported: true
        })
      : h('span', '-')

  const renderTag = (enabled: boolean, enabledText: string, disabledText: string) =>
    h(ElTag, { type: enabled ? 'success' : 'info' }, () => (enabled ? enabledText : disabledText))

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
      apiFn: fetchGetAppstoreAppList,
      apiParams: { page: 1, pageSize: 20 },
      columnsFactory: () => [
        { type: 'selection' as const, width: 55, fixed: 'left' as const, disabled: true },
        { type: 'index', label: '序号', width: 70 },
        { prop: 'icon_url', label: '图标', width: 88, formatter: renderIcon },
        { prop: 'name', label: '应用名称', minWidth: 140 },
        { prop: 'version', label: '版本号', minWidth: 110 },
        {
          prop: 'category',
          label: '分类',
          width: 100,
          formatter: (row: AppItem) =>
            appstoreCategoryOptions.find((item) => item.value === String(row.category))?.label ||
            row.category
        },
        {
          prop: 'is_paid',
          label: '付费',
          width: 90,
          formatter: (row: AppItem) => renderTag(Number(row.is_paid) === 1, '付费', '免费')
        },
        {
          prop: 'status',
          label: '状态',
          width: 90,
          formatter: (row: AppItem) => renderTag(Number(row.status) === 1, '启用', '禁用')
        },
        { prop: 'sort', label: '排序', width: 90 },
        { prop: 'description', label: '软件说明', minWidth: 220, showOverflowTooltip: true },
        {
          prop: 'operation',
          label: '操作',
          width: 150,
          fixed: 'right',
          formatter: (row: AppItem) =>
            h('div', [
              h(ArtButtonTable, { type: 'edit', onClick: () => openDialog(row) }),
              h(ArtButtonTable, {
                icon: Number(row.status) === 1 ? 'ri:stop-circle-line' : 'ri:checkbox-circle-line',
                tooltip: Number(row.status) === 1 ? '禁用' : '启用',
                iconClass:
                  Number(row.status) === 1
                    ? 'bg-warning/12 text-warning'
                    : 'bg-success/12 text-success',
                onClick: () => handleChangeStatus(row)
              }),
              h(ArtButtonTable, { type: 'delete', onClick: () => handleDelete(row) })
            ])
        }
      ]
    }
  })

  const { batchDeleting, hasSelection, handleSelectionChange, handleBatchDelete } =
    useBatchDelete<AppItem>({
      selectedRows,
      getLabel: (row) => row.name || `ID ${row.id}`,
      deleteFn: (row) =>
        fetchDeleteAppstoreApp(row.id, {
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

  const openDialog = (row?: AppItem) => {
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
      await fetchSaveAppstoreApp(form)
      dialogVisible.value = false
      form.id ? await refreshUpdate() : await refreshCreate()
    } finally {
      submitting.value = false
    }
  }

  const handleChangeStatus = async (row: AppItem) => {
    await fetchChangeAppstoreAppStatus(row.id)
    await refreshUpdate()
  }

  const handleDelete = async (row: AppItem) => {
    await ElMessageBox.confirm(`确定删除软件「${row.name}」吗？`, '删除确认', {
      type: 'warning',
      confirmButtonText: '确定',
      cancelButtonText: '取消'
    })
    await fetchDeleteAppstoreApp(row.id)
    await refreshRemove()
  }
</script>

<style scoped>
  :deep(.appstore-app-icon) {
    width: 44px;
    height: 44px;
    border-radius: 6px;
    border: 1px solid var(--el-border-color-lighter);
    background: var(--el-fill-color-light);
  }

  .appstore-form-media {
    width: 100%;
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    gap: 12px;
    align-items: end;
  }

  @media (max-width: 767px) {
    .appstore-form-media {
      grid-template-columns: 1fr;
      align-items: start;
    }
  }
</style>
