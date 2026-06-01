<template>
  <AdminLayout>
    <Head title="Editar Link de Teste" />
    
    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex items-center mb-6">
              <Link :href="route('admin.test-links.index')" 
                    class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i> Voltar
              </Link>
              <h2 class="text-2xl font-bold text-gray-800">Editar Link de Teste</h2>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nome -->
                <div>
                  <InputLabel for="name" value="Nome do Link *" />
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

                <!-- Prioridade -->
                <div>
                  <InputLabel for="priority" value="Prioridade *" />
                  <select 
                    id="priority"
                    v-model="form.priority"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    required
                  >
                    <option value="1">1 - Mais alta</option>
                    <option value="2">2 - Alta</option>
                    <option value="3">3 - Média</option>
                    <option value="4">4 - Baixa</option>
                    <option value="5">5 - Mais baixa</option>
                  </select>
                  <InputError class="mt-2" :message="form.errors.priority" />
                </div>
              </div>

              <!-- URL -->
              <div>
                <InputLabel for="url" value="URL do Link *" />
                <TextInput
                  id="url"
                  type="url"
                  class="mt-1 block w-full"
                  v-model="form.url"
                  placeholder="https://..."
                  required
                />
                <InputError class="mt-2" :message="form.errors.url" />
                <p class="text-sm text-gray-500 mt-1">
                  URL completa para o sistema de teste ou API
                </p>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Username -->
                <div>
                  <InputLabel for="username" value="Usuário" />
                  <TextInput
                    id="username"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.username"
                  />
                  <InputError class="mt-2" :message="form.errors.username" />
                  <p class="text-sm text-gray-500 mt-1">
                    Deixe vazio se for gerado automaticamente
                  </p>
                </div>

                <!-- Password -->
                <div>
                  <InputLabel for="password" value="Senha" />
                  <TextInput
                    id="password"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.password"
                  />
                  <InputError class="mt-2" :message="form.errors.password" />
                  <p class="text-sm text-gray-500 mt-1">
                    Deixe vazio se for gerado automaticamente
                  </p>
                </div>
              </div>

              <!-- Statistics -->
              <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Estatísticas</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Total de Usos</label>
                    <div class="text-2xl font-bold text-blue-600">{{ testLink.usage_count || 0 }}</div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Último Uso</label>
                    <div class="text-sm text-gray-600">
                      {{ testLink.last_used_at ? formatDate(testLink.last_used_at) : 'Nunca usado' }}
                    </div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Criado em</label>
                    <div class="text-sm text-gray-600">{{ formatDate(testLink.created_at) }}</div>
                  </div>
                </div>
              </div>

              <!-- Opções -->
              <div class="space-y-4">
                <div class="flex items-center">
                  <Checkbox
                    id="is_adult"
                    name="is_adult"
                    v-model:checked="form.is_adult"
                  />
                  <InputLabel for="is_adult" value="Conteúdo Adulto" class="ml-2" />
                </div>
                
                <div class="flex items-center">
                  <Checkbox
                    id="is_active"
                    name="is_active"
                    v-model:checked="form.is_active"
                  />
                  <InputLabel for="is_active" value="Link Ativo" class="ml-2" />
                </div>
              </div>

              <!-- Notas -->
              <div>
                <InputLabel for="notes" value="Notas/Observações" />
                <textarea
                  id="notes"
                  v-model="form.notes"
                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                  rows="3"
                  placeholder="Observações internas sobre este link..."
                ></textarea>
                <InputError class="mt-2" :message="form.errors.notes" />
              </div>

              <!-- Botões -->
              <div class="flex items-center justify-end mt-6 space-x-4">
                <Link :href="route('admin.test-links.index')" 
                      class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                  Cancelar
                </Link>
                <PrimaryButton :disabled="form.processing">
                  {{ form.processing ? 'Salvando...' : 'Atualizar Link' }}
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
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import Checkbox from '@/Components/Checkbox.vue'

const props = defineProps({
  testLink: Object
})

const form = useForm({
  name: props.testLink.name,
  url: props.testLink.url,
  username: props.testLink.username || '',
  password: props.testLink.password || '',
  is_adult: props.testLink.is_adult,
  is_active: props.testLink.is_active,
  priority: props.testLink.priority,
  notes: props.testLink.notes || ''
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const submit = () => {
  form.put(route('admin.test-links.update', props.testLink.id))
}
</script>