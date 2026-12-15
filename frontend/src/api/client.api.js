import axiosClient from './axios'
import { API } from '@/constants/api'

function toFileFormData(file) {
  const formData = new FormData()
  formData.append('file', file)

  return formData
}

export const clientApi = {
  list: (params) => axiosClient.post(API.CLIENTS.LIST, params),
  get: (id) => axiosClient.post(API.CLIENTS.GET, { id }),
  add: (payload) => axiosClient.post(API.CLIENTS.ADD, payload),
  edit: (payload) => axiosClient.post(API.CLIENTS.EDIT, payload),
  delete: (id) => axiosClient.post(API.CLIENTS.DELETE, { id }),
  import: (file) => axiosClient.post(API.CLIENTS.IMPORT, toFileFormData(file)),
  importStatus: (id) => axiosClient.post(API.CLIENTS.IMPORT_STATUS, { id }),
}
