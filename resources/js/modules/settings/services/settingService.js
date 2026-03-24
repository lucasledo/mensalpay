import api from '@/services/api'

export default {
  get(params) {
    return api.get('/api/settings', { params })
  },
  store(data) {
    return api.post('/api/settings', data)
  },
  update(id, data) {
    return api.put(`/api/settings/${id}`, data)
  },
  delete(id) {
    return api.delete(`/settings/${id}`)
  }
}