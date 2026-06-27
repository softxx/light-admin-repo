import request from '@/utils/http'
import { normalizePaginationRequestParams } from '@/utils/table/tableUtils'

interface RequestMessageOptions {
  showSuccessMessage?: boolean
  showErrorMessage?: boolean
}

function normalizeListParams(params?: Record<string, any>) {
  return params ? normalizePaginationRequestParams(params) : params
}

export function fetchGetAppstoreAppList(params?: Api.Appstore.AppSearchParams) {
  return request.post<Api.Appstore.AppList>({
    url: '/appstore/app/list',
    params: normalizeListParams(params as Record<string, any>)
  })
}

export function fetchSaveAppstoreApp(params: Api.Appstore.AppPayload) {
  return request.request<void>({
    url: params.id ? `/appstore/app/${params.id}` : '/appstore/app',
    method: params.id ? 'PUT' : 'POST',
    params,
    showSuccessMessage: true
  })
}

export function fetchDeleteAppstoreApp(id: number | string, options: RequestMessageOptions = {}) {
  return request.del<void>({
    url: `/appstore/app/${id}`,
    showSuccessMessage: true,
    ...options
  })
}

export function fetchChangeAppstoreAppStatus(id: number | string) {
  return request.put<void>({
    url: `/appstore/app/changeStatus/${id}`,
    showSuccessMessage: true
  })
}

export function fetchGetAppstoreCardList(params?: Api.Appstore.CardSearchParams) {
  return request.post<Api.Appstore.CardList>({
    url: '/appstore/card/list',
    params: normalizeListParams(params as Record<string, any>)
  })
}

export function fetchGenerateAppstoreCards(params: Api.Appstore.GenerateCardPayload) {
  return request.post<Api.Appstore.GenerateCardResponse>({
    url: '/appstore/card/generate',
    params,
    showSuccessMessage: true
  })
}

export function fetchSaveAppstoreCard(params: Api.Appstore.CardPayload) {
  return request.put<void>({
    url: `/appstore/card/${params.id}`,
    params,
    showSuccessMessage: true
  })
}

export function fetchDeleteAppstoreCard(id: number | string, options: RequestMessageOptions = {}) {
  return request.del<void>({
    url: `/appstore/card/${id}`,
    showSuccessMessage: true,
    ...options
  })
}

export function fetchGetAppstoreBlacklist(params?: Api.Appstore.BlacklistSearchParams) {
  return request.post<Api.Appstore.BlacklistList>({
    url: '/appstore/blacklist/list',
    params: normalizeListParams(params as Record<string, any>)
  })
}

export function fetchSaveAppstoreBlacklist(params: Api.Appstore.BlacklistPayload) {
  return request.request<void>({
    url: params.id ? `/appstore/blacklist/${params.id}` : '/appstore/blacklist',
    method: params.id ? 'PUT' : 'POST',
    params,
    showSuccessMessage: true
  })
}

export function fetchDeleteAppstoreBlacklist(
  id: number | string,
  options: RequestMessageOptions = {}
) {
  return request.del<void>({
    url: `/appstore/blacklist/${id}`,
    showSuccessMessage: true,
    ...options
  })
}

export function fetchGetAppstoreMonitor(params?: Api.Appstore.MonitorSearchParams) {
  return request.post<Api.Appstore.MonitorList>({
    url: '/appstore/monitor/list',
    params: normalizeListParams(params as Record<string, any>)
  })
}

export function fetchAppstoreMonitorToBlacklist(id: number | string) {
  return request.post<void>({
    url: `/appstore/monitor/${id}/blacklist`,
    showSuccessMessage: true
  })
}

export function fetchDeleteAppstoreMonitor(
  id: number | string,
  options: RequestMessageOptions = {}
) {
  return request.del<void>({
    url: `/appstore/monitor/${id}`,
    showSuccessMessage: true,
    ...options
  })
}

export function fetchGetAppstoreSetting() {
  return request.post<Api.Appstore.Setting>({
    url: '/appstore/setting/query'
  })
}

export function fetchSaveAppstoreSetting(params: Api.Appstore.Setting) {
  return request.post<Api.Appstore.Setting>({
    url: '/appstore/setting',
    params,
    showSuccessMessage: true
  })
}
