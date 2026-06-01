<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    captcha: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    captcha_token: props.captcha.token,
    captcha_answer: '',
    website: '', // honeypot
});

const captchaQuestion = ref(props.captcha.question);
const refreshingCaptcha = ref(false);

const submit = () => {
    form.post(route('register'), {
        onError: () => {
            refreshCaptcha();
            form.captcha_answer = '';
        },
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const refreshCaptcha = async () => {
    refreshingCaptcha.value = true;
    try {
        const { data } = await axios.get(route('auth.captcha.refresh'));
        form.captcha_token = data.token;
        captchaQuestion.value = data.question;
        form.captcha_answer = '';
    } catch (e) {
        // silent
    } finally {
        refreshingCaptcha.value = false;
    }
};
</script>

<template>
    <GuestLayout>
        <Head title="Criar conta - Fusion Streaming" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" value="Nome" />
                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    data-testid="register-name-input"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="E-mail" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    data-testid="register-email-input"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Senha" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                    data-testid="register-password-input"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" value="Confirmar senha" />
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                    data-testid="register-password-confirmation-input"
                />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <!-- Honeypot -->
            <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                <label for="website">Não preencha este campo</label>
                <input
                    id="website"
                    v-model="form.website"
                    type="text"
                    tabindex="-1"
                    autocomplete="off"
                />
            </div>

            <!-- Captcha -->
            <div class="mt-4" data-testid="register-captcha-block">
                <InputLabel for="captcha_answer" value="Desafio de segurança" />
                <div class="flex items-stretch gap-2 mt-1">
                    <div class="flex-1 flex items-center justify-between gap-3 px-4 py-2 bg-gray-100 border border-gray-300 rounded-md" data-testid="register-captcha-question">
                        <span class="text-gray-800 text-sm font-medium select-none">{{ captchaQuestion }}</span>
                        <button
                            type="button"
                            @click="refreshCaptcha"
                            :disabled="refreshingCaptcha"
                            class="text-gray-500 hover:text-red-500 transition-colors disabled:opacity-50"
                            title="Gerar novo desafio"
                            data-testid="register-captcha-refresh-btn"
                        >
                            <i :class="['fas', refreshingCaptcha ? 'fa-spinner fa-spin' : 'fa-rotate']"></i>
                        </button>
                    </div>
                    <TextInput
                        id="captcha_answer"
                        v-model="form.captcha_answer"
                        type="text"
                        inputmode="numeric"
                        pattern="-?\d+"
                        required
                        autocomplete="off"
                        class="block w-24 text-center"
                        placeholder="?"
                        data-testid="register-captcha-input"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.captcha_answer" data-testid="register-captcha-error" />
                <InputError v-if="!form.errors.captcha_answer" class="mt-2" :message="form.errors.captcha_token" />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <Link
                    :href="route('login')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Já tem conta?
                </Link>

                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                    data-testid="register-submit-btn"
                >
                    Criar conta
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
