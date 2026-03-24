import api from '@/services/api'

export default {

  get(params) {
    return api.get('/api/users', { params })
  },

  store(data) {
    return api.post('/api/users', data)
  },

  update(id, data) {
    return api.put(`/api/users/${id}`, data)
  },

  delete(id) {
    return api.delete(`/api/users/${id}`)
  },

  roles() {
    return api.get('/api/users/roles')
  }

}