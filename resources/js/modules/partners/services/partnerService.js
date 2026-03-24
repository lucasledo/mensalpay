import api from '@/services/api'

export default {

  get(params) {
    return api.get('/api/partners', { params })
  },

  store(data) {
    return api.post('/api/partners', data)
  },

  update(id, data) {
    return api.put(`/api/partners/${id}`, data)
  },

  delete(id) {
    return api.delete(`/api/partners/${id}`)
  },

  options() {
    return api.get('/api/partners/options')
  },

  search(params){
    return api.get('/api/partners/search',{ params })
  },
}