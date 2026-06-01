<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Perfil - Ponto Sky Admin" />

    <AdminLayout>
        <!-- Page Header -->
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Configurações do Perfil
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Gerencie suas informações pessoais e configurações de segurança
                        </p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="h-8 w-8 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center">
                            <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <!-- Profile Information Section -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Informações do Perfil
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Atualize suas informações de perfil e endereço de email
                    </p>
                </div>
                <div class="p-6">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-2xl"
                    />
                </div>
            </div>

            <!-- Password Section -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Alterar Senha
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Mantenha sua conta segura usando uma senha forte
                    </p>
                </div>
                <div class="p-6">
                    <UpdatePasswordForm class="max-w-2xl" />
                </div>
            </div>

            <!-- Delete Account Section -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden border-2 border-red-200 dark:border-red-800">
                <div class="px-6 py-4 border-b border-red-200 dark:border-red-800">
                    <h3 class="text-lg font-semibold text-red-900 dark:text-red-300">
                        Zona de Perigo
                    </h3>
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                        Ações irreversíveis que afetam permanentemente sua conta
                    </p>
                </div>
                <div class="p-6 bg-red-50 dark:bg-red-900/10">
                    <DeleteUserForm class="max-w-2xl" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
