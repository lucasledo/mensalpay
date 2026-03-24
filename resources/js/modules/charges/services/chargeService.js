import api from '@/services/api'

export default {

    list(params) {
        return api.get('/api/charges', { params })
    },
    store(data) {
        return api.post('/api/charges', data)
    },
    update(id, data) {
        return api.put(`/api/charges/${id}`, data)
    },
    delete(id) {
        return api.delete(`/api/charges/${id}`)
    },
}