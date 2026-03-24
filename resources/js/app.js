import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import { vMaska } from 'maska/vue'
import { Money3Directive } from 'v-money3'
import { appHelper } from './helpers/appHelper'
import { CkeditorPlugin } from '@ckeditor/ckeditor5-vue'
import App from './App.vue'

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.directive('maska', vMaska)
app.directive('money3', Money3Directive)
app.config.globalProperties.$helper = appHelper
app.use(CkeditorPlugin)
app.mount('#app')