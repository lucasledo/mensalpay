import api from '@/services/api'

export default {

  get(params) {
    return api.get('/api/roles', { params })
  },

  store(data) {
    return api.post('/api/roles', data)
  },

  update(id, data) {
    return api.put(`/api/roles/${id}`, data)
  },

  delete(id) {
    return api.delete(`/api/roles/${id}`)
  },

  permissions() {
    return api.get('/api/roles/permissions')
  }

}