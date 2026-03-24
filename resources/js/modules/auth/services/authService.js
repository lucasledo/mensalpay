import api from '../../../services/api'

export default {

  async login(credentials) {
    await api.get('/sanctum/csrf-cookie')

    return api.post('/api/login', credentials)
  },

  async logout() {
    return api.post('/api/logout')
  },

  async user() {
    return api.get('/api/user')
  }

}