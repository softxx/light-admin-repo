<template>
  <div class="art-full-height">
    <ElCard class="appstore-setting-card">
      <ElForm
        ref="formRef"
        v-loading="loading"
        :model="form"
        :rules="rules"
        label-width="116px"
        class="appstore-setting-form"
      >
        <ElRow :gutter="18">
          <ElCol :xs="24" :md="12">
            <ElFormItem label="软件源名称" prop="name">
              <ElInput v-model="form.name" placeholder="请输入软件源名称" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :md="12">
            <ElFormItem label="识别标符" prop="identifier">
              <ElInput v-model="form.identifier" placeholder="请输入源识别标符" />
            </ElFormItem>
          </ElCol>
          <ElCol :span="24">
            <ElFormItem label="软件源公告" prop="message">
              <ElInput
                v-model="form.message"
                type="textarea"
                :rows="5"
                placeholder="请输入软件源公告"
              />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :md="12">
            <ElFormItem label="软件来源" prop="sourceURL">
              <ElInput v-model="form.sourceURL" placeholder="请输入 /appstore 地址" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :md="12">
            <ElFormItem label="源图标" prop="sourceicon">
              <ElInput v-model="form.sourceicon" placeholder="请输入源图标地址" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :md="12">
            <ElFormItem label="发卡地址" prop="payURL">
              <ElInput v-model="form.payURL" placeholder="请输入用户购买卡密地址" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :md="12">
            <ElFormItem label="解锁接口" prop="unlockURL">
              <ElInput v-model="form.unlockURL" placeholder="请输入卡密解锁接口地址" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="软件源加密" prop="opencry">
              <ElSwitch v-model="form.opencry" :active-value="1" :inactive-value="0" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="拉黑添加者" prop="openblack">
              <ElSwitch v-model="form.openblack" :active-value="1" :inactive-value="0" />
            </ElFormItem>
          </ElCol>
          <ElCol :xs="24" :sm="8">
            <ElFormItem label="拉黑破解者" prop="openblack2">
              <ElSwitch v-model="form.openblack2" :active-value="1" :inactive-value="0" />
            </ElFormItem>
          </ElCol>
        </ElRow>
      </ElForm>

      <div class="appstore-setting-actions">
        <ElButton :loading="loading" @click="loadSettings">刷新</ElButton>
        <ElButton type="primary" :loading="submitting" @click="handleSubmit">保存配置</ElButton>
      </div>
    </ElCard>
  </div>
</template>

<script setup lang="ts">
  import type { FormInstance, FormRules } from 'element-plus'
  import { fetchGetAppstoreSetting, fetchSaveAppstoreSetting } from '@/api/appstore'

  defineOptions({ name: 'AppstoreSetting' })

  const formRef = ref<FormInstance>()
  const loading = ref(false)
  const submitting = ref(false)

  const defaultForm = (): Api.Appstore.Setting => ({
    name: '',
    message: '',
    identifier: '',
    sourceURL: '',
    sourceicon: '',
    payURL: '',
    unlockURL: '',
    opencry: 0,
    openblack: 0,
    openblack2: 0
  })

  const form = reactive<Api.Appstore.Setting>(defaultForm())

  const rules = reactive<FormRules>({
    name: [{ required: true, message: '请输入软件源名称', trigger: 'blur' }],
    sourceURL: [{ required: true, message: '请输入软件来源地址', trigger: 'blur' }],
    unlockURL: [{ required: true, message: '请输入解锁接口地址', trigger: 'blur' }]
  })

  const normalizeSwitch = (value: unknown) =>
    ['1', 'true', 'yes', 'on'].includes(String(value ?? '').toLowerCase()) ? 1 : 0

  const assignSettings = (settings: Api.Appstore.Setting) => {
    Object.assign(form, defaultForm(), settings, {
      opencry: normalizeSwitch(settings.opencry),
      openblack: normalizeSwitch(settings.openblack),
      openblack2: normalizeSwitch(settings.openblack2)
    })
  }

  const loadSettings = async () => {
    loading.value = true
    try {
      const settings = await fetchGetAppstoreSetting()
      assignSettings(settings || {})
    } finally {
      loading.value = false
    }
  }

  const handleSubmit = async () => {
    await formRef.value?.validate()
    submitting.value = true
    try {
      const settings = await fetchSaveAppstoreSetting(form)
      assignSettings(settings || {})
    } finally {
      submitting.value = false
    }
  }

  onMounted(loadSettings)
</script>

<style scoped>
  .appstore-setting-card {
    margin-top: 0;
  }

  .appstore-setting-form {
    max-width: 1080px;
  }

  .appstore-setting-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    max-width: 1080px;
  }
</style>
