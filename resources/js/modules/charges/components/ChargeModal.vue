<script setup>
import { ref, watch, onMounted, onBeforeUnmount, nextTick } from 'vue'
import chargeService from '../services/chargeService'
import { useSettingsStore } from '@/stores/settingsStore'
import { useToastStore } from '@/stores/toastStore'
import SearchSelect from '../../../components/ui/SearchSelect.vue'
import { appHelper } from '@/helpers/appHelper'
import ClassicEditor from '@ckeditor/ckeditor5-build-classic'
import IMask from 'imask'
import AutoNumeric from 'autonumeric'

const inputValue = ref(null)
let autoNumericInstance = null

onMounted(() => {

  autoNumericInstance = new AutoNumeric(inputValue.value, {
     currencySymbol: 'R$ ',
    decimalCharacter: ',',
    digitGroupSeparator: '.',
    decimalPlaces: 2,
    decimalPlacesShownOnFocus: 2,
    decimalPlacesShownOnBlur: 2,
    minimumValue: '0',
    modifyValueOnWheel: false
  })

    // Sync current form value after AutoNumeric is ready.
    autoNumericInstance.set(form.value.value || 0)

})

const props = defineProps({
charge:Object
})

const emit = defineEmits(['close','saved'])

const toast = useToastStore()
const settings = useSettingsStore()

const loading = ref(false)
const errors = ref({})

const form = ref({
title:'',
value:'0,00',
type:'',
model:'',
content:'',
partner_id:null,
})

const editor = ClassicEditor
const content = ref('')

watch(()=>props.charge,(val)=>{
if(!val) {
    form.value = {
        title:'',
        value:'0,00',
        type:'',
        model:'',
        content:'',
        partner_id:null,
    }

    if (autoNumericInstance) {
        autoNumericInstance.set(0)
    }

    return
}

form.value = {
title:val.title,
value: val.value,
type:val.type,
model:val.model,
content:val.content,
partner_id:val.partner_id,
}

if (autoNumericInstance) {
    autoNumericInstance.set(val.value ?? 0)
}

},{immediate:true})

const handleSubmit = async ()=>{
    loading.value = true
console.log(form.value.value)
console.log(autoNumericInstance.getNumber())
    const payload = {
       ...form.value,
      value: autoNumericInstance.getNumber()
    }

    try{
        if(props.charge){

            await chargeService.update(props.charge.id, payload)
            toast.show('Cobrança atualizada')

        }else{

            await chargeService.store(payload)
            toast.show('Cobrança criada')

        }

        emit('saved')
        emit('close')

    }catch (error){

        console.log(error)

        if (error.response?.status === 422) {
            errors.value = error.response.data.errors
        } else {
            toast.show('Erro ao salvar', 'error')
        }

    }finally{
        loading.value=false
    }
}

const handleTypeChange = () => {
  form.value.title = appHelper.formatLabel(form.value.type)
}
</script>

<template>
   <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        
        <div class="bg-white dark:bg-gray-800 w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden">

            <div class="flex justify-between items-center p-6 border-b dark:border-gray-700">
                <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
                {{ props.charge ? 'Edit Cobrança' : 'Nova Cobrança' }}
                </h2>

                <button @click="$emit('close')" class="text-gray-500 hover:text-red-500">
                ✕
                </button>
            </div>

             <!-- Body -->
            <div class="p-6 max-h-[70vh] overflow-y-auto">  
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="form-label">Sócio</label>
                        <SearchSelect
                            v-model="form.partner_id"
                            endpoint="/api/partners/search"
                            label="name"
                            findEndpoint="/api/partners"
                            placeholder="Buscar sócio..."
                        />
                        <p v-if="errors.partner_id" class="text-sm text-red-500 mt-1">
                            {{ errors.partner_id[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="form-label">Tipo</label>
                        <select v-model="form.type" @change="handleTypeChange" class="form-input w-full">
                            <option disabled value="">
                            Selecione
                            </option>

                            <option
                            v-for="type in settings.get('charge.type')"
                            :key="type"
                            :value="type"
                            >
                            {{ appHelper.formatLabel(type) }}
                            </option>
                        </select>
                        <p v-if="errors.type" class="text-sm text-red-500 mt-1">
                            {{ errors.type[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="form-label">Título</label>
                        <input v-model="form.title" class="form-input w-full"/>
                        <p v-if="errors.title" class="text-sm text-red-500 mt-1">
                            {{ errors.title[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="form-label">Valor</label>
                        <input v-model="form.value" ref="inputValue" class="form-input w-full"/>
                        <p v-if="errors.value" class="text-sm text-red-500 mt-1">
                            {{ errors.value[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="form-label">Modelo</label>

                        <select v-model="form.model" class="form-input w-full">

                        <option disabled value="">
                            Selecione
                        </option>

                        <option
                            v-for="model in settings.get('charge.model')"
                            :key="model"
                            :value="model"
                        >
                            {{ model }}
                        </option>

                        </select>
                        <p v-if="errors.model" class="text-sm text-red-500 mt-1">
                            {{ errors.model[0] }}   
                        </p>
                    </div>

                    <div class="md:col-span-2">

                    <label class="form-label">Descrição</label>

                    <div class="ck-wrapper">
                        <ckeditor
                            :editor="editor"
                            v-model="form.content"
                        />
                        </div>

                    </div>

                </div>
            </div>

            <div class="flex justify-end gap-4 p-6 border-t dark:border-gray-700">
                <button
                @click="$emit('close')"
                class="px-4 py-2 bg-gray-200 rounded-xl"
                >
                Cancelar
                </button>

                <button
                @click="handleSubmit"
                :disabled="loading"
                class="px-6 py-2 bg-emerald-600 text-white rounded-xl"
                >
                    {{ loading ? 'Salvando...' : 'Salvar' }}
                </button>
            </div>
        </div>
    </div>
</template>