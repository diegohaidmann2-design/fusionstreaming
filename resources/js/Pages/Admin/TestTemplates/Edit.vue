<template>
  <AdminLayout>
    <Head title="Editar Template" />
    
    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex items-center mb-6">
              <Link :href="route('admin.test-templates.index')" 
                    class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i> Voltar
              </Link>
              <h2 class="text-2xl font-bold text-gray-800">Editar Template: {{ template.name }}</h2>
            </div>

            <form @submit.prevent="submitForm" class="space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <InputLabel for="name" value="Nome do Template *" />
                  <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                  />
                  <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div>
                  <InputLabel for="type" value="Tipo de Mensagem *" />
                  <select
                    id="type"
                    v-model="form.type"
                    required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500"
                  >
                    <option value="">Selecione um tipo</option>
                    <option value="email">E-mail</option>
                    <option value="sms">SMS</option>
                    <option value="whatsapp">WhatsApp</option>
                  </select>
                  <InputError class="mt-2" :message="form.errors.type" />
                </div>
              </div>

              <div>
                <InputLabel for="subject" value="Assunto/Título *" />
                <TextInput
                  id="subject"
                  type="text"
                  class="mt-1 block w-full"
                  v-model="form.subject"
                  required
                />
                <InputError class="mt-2" :message="form.errors.subject" />
                <p class="text-sm text-gray-500 mt-1">
                  Para WhatsApp e SMS, este será o título da mensagem
                </p>
              </div>

              <div>
                <InputLabel for="content" value="Conteúdo da Mensagem *" />
                <textarea
                  id="content"
                  v-model="form.content"
                  required
                  rows="8"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500"
                  placeholder="Digite o conteúdo da mensagem..."
                ></textarea>
                <InputError class="mt-2" :message="form.errors.content" />
                <div class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded">
                  <p class="text-sm font-medium text-blue-800 mb-2">Variáveis disponíveis:</p>
                  <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-xs">
                    <code class="bg-blue-100 px-2 py-1 rounded">{{name}}</code>
                    <code class="bg-blue-100 px-2 py-1 rounded">{{url}}</code>
                    <code class="bg-blue-100 px-2 py-1 rounded">{{username}}</code>
                    <code class="bg-blue-100 px-2 py-1 rounded">{{password}}</code>
                    <code class="bg-blue-100 px-2 py-1 rounded">{{expires_at}}</code>
                    <code class="bg-blue-100 px-2 py-1 rounded">{{link_name}}</code>
                  </div>
                </div>
              </div>

              <div>
                <InputLabel for="description" value="Descrição (Opcional)" />
                <textarea
                  id="description"
                  v-model="form.description"
                  rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500"
                  placeholder="Descreva quando este template deve ser usado..."
                ></textarea>
                <InputError class="mt-2" :message="form.errors.description" />
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center">
                  <input
                    id="is_active"
                    type="checkbox"
                    v-model="form.is_active"
                    class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                  />
                  <label for="is_active" class="ml-2 block text-sm text-gray-900">
                    Template ativo
                  </label>
                </div>

                <div class="flex items-center">
                  <input
                    id="is_default"
                    type="checkbox"
                    v-model="form.is_default"
                    class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                  />
                  <label for="is_default" class="ml-2 block text-sm text-gray-900">
                    Definir como padrão para este tipo
                  </label>
                </div>
              </div>

              <!-- Preview Section -->
              <div v-if="form.content" class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Preview da Mensagem</h3>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                  <div class="mb-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                      {{ getTypeText(form.type) }}
                    </span>
                  </div>
                  <div v-if="form.subject" class="mb-2">
                    <strong class="text-gray-700">{{ form.subject }}</strong>
                  </div>
                  <div class="whitespace-pre-wrap text-gray-600">{{ previewContent }}</div>
                </div>
              </div>

              <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <Link :href="route('admin.test-templates.index')" 
                      class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                  Cancelar
                </Link>
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                  {{ form.processing ? 'Salvando...' : 'Salvar Alterações' }}
                </PrimaryButton>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

const props = defineProps({
  template: Object
})

const form = useForm({
  name: props.template.name,
  type: props.template.type,
  subject: props.template.subject,
  content: props.template.content,
  description: props.template.description || '',
  is_active: props.template.is_active,
  is_default: props.template.is_default,
  variables: props.template.variables || []
})

const previewContent = computed(() => {
  let content = form.content
  const sampleVariables = {
    name: 'João Silva',
    url: 'http://exemplo.com:8080',
    username: 'usuario123',
    password: 'senha456',
    expires_at: '25/08/2025 às 12:00',
    link_name: 'Servidor Premium'
  }
  
  Object.keys(sampleVariables).forEach(key => {
    const regex = new RegExp(`\\{\\{${key}\\}\\}`, 'g')
    content = content.replace(regex, sampleVariables[key])
  })
  
  return content
})

const getTypeText = (type) => {
  switch (type) {
    case 'email': return 'E-mail'
    case 'sms': return 'SMS'
    case 'whatsapp': return 'WhatsApp'
    default: return 'Não selecionado'
  }
}

const submitForm = () => {
  form.put(route('admin.test-templates.update', props.template.id))
}
</script>