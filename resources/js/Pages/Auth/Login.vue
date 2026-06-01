<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    captcha: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
    captcha_token: props.captcha.token,
    captcha_answer: '',
    website: '', // honeypot
});

const captchaQuestion = ref(props.captcha.question);
const refreshingCaptcha = ref(false);

const showPassword = ref(false);
const showForgotModal = ref(false);
const resetEmail = ref('');
const isResetting = ref(false);
const resetMessage = ref('');
const resetError = ref('');

const submit = () => {
    form.post(route('login'), {
        onError: () => {
            // Always refresh captcha after a failed attempt (single-use tokens).
            refreshCaptcha();
            form.captcha_answer = '';
        },
        onFinish: () => form.reset('password'),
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
        // silent fail — user can reload
    } finally {
        refreshingCaptcha.value = false;
    }
};

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

const handleForgotPassword = () => {
    showForgotModal.value = true;
    resetEmail.value = form.email;
    resetMessage.value = '';
    resetError.value = '';
};

const closeForgotModal = () => {
    showForgotModal.value = false;
    resetEmail.value = '';
    resetMessage.value = '';
    resetError.value = '';
};

const handlePasswordReset = async () => {
    isResetting.value = true;
    resetMessage.value = '';
    resetError.value = '';
    try {
        await axios.post(route('password.email'), { email: resetEmail.value });
        resetMessage.value = 'Se este e-mail estiver cadastrado, você receberá um link de recuperação em alguns minutos.';
    } catch (err) {
        const apiMsg = err?.response?.data?.errors?.email?.[0];
        resetError.value = apiMsg || 'Não foi possível enviar o e-mail. Tente novamente.';
    } finally {
        isResetting.value = false;
    }
};
</script>

<template>
    <div class="min-h-screen bg-black text-white font-inter">
        <Head title="Login - Fusion Streaming" />

        <!-- Header -->
        <header class="fixed top-0 w-full z-50 bg-black/90 backdrop-blur-sm border-b border-gray-800">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <!-- Back Button -->
                <div class="flex items-center space-x-4">
                    <Link :href="route('home')" class="flex items-center text-gray-300 hover:text-white transition-colors cursor-pointer">
                        <i class="fas fa-arrow-left mr-2"></i>
                        <span>Voltar</span>
                    </Link>
                </div>
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-red-600 to-red-500 rounded flex items-center justify-center">
                        <i class="fas fa-play text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Fusion<span class="text-red-500">Streaming</span></span>
                </div>
                <!-- Empty space for balance -->
                <div class="flex items-center">
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="pt-20 min-h-screen flex items-center justify-center bg-gradient-to-br from-black via-gray-900 to-black">
            <div class="w-full max-w-md mx-auto px-6 py-12">
                <!-- Login Card -->
                <div class="bg-gradient-to-b from-gray-800/80 to-gray-900/80 backdrop-blur-sm p-8 border border-gray-700 rounded-lg">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold mb-2">Entrar</h1>
                        <p class="text-gray-300">Acesse sua conta</p>
                        
                        <!-- Status Message -->
                        <div v-if="status" class="mt-4 p-4 rounded-lg bg-green-500/20 border border-green-500/30 text-green-200 text-sm">
                            {{ status }}
                        </div>
                    </div>

                    <!-- Login Form -->
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                E-mail
                            </label>
                            <div class="relative">
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    class="w-full px-4 py-3 pl-12 bg-gray-700/50 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors text-sm rounded-lg"
                                    placeholder="seu@email.com"
                                />
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-envelope text-sm"></i>
                                </div>
                            </div>
                            <div v-if="form.errors.email" class="mt-1 text-red-400 text-sm">{{ form.errors.email }}</div>
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                                Senha
                            </label>
                            <div class="relative">
                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-4 py-3 pl-12 pr-12 bg-gray-700/50 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors text-sm rounded-lg"
                                    placeholder="Digite sua senha"
                                />
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-lock text-sm"></i>
                                </div>
                                <button
                                    type="button"
                                    @click="togglePassword"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition-colors cursor-pointer"
                                >
                                    <i :class="['fas', showPassword ? 'fa-eye-slash' : 'fa-eye', 'text-sm']"></i>
                                </button>
                            </div>
                            <div v-if="form.errors.password" class="mt-1 text-red-400 text-sm">{{ form.errors.password }}</div>
                        </div>

                        <!-- Forgot Password Link -->
                        <div class="text-right">
                            <button
                                type="button"
                                @click="handleForgotPassword"
                                v-if="canResetPassword"
                                class="text-sm text-red-500 hover:text-red-400 transition-colors cursor-pointer"
                                data-testid="forgot-password-btn"
                            >
                                Esqueci minha senha
                            </button>
                        </div>

                        <!-- Honeypot (hidden from humans, bots will fill) -->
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

                        <!-- Anti-bot Captcha Challenge -->
                        <div data-testid="captcha-block">
                            <label for="captcha_answer" class="block text-sm font-medium text-gray-300 mb-2">
                                Desafio de segurança <span class="text-xs text-gray-500">(prove que você não é um robô)</span>
                            </label>
                            <div class="flex items-stretch gap-2">
                                <div class="flex-1 flex items-center justify-between gap-3 px-4 py-3 bg-gray-700/40 border border-gray-600 rounded-lg" data-testid="captcha-question">
                                    <span class="text-white text-sm font-medium select-none">{{ captchaQuestion }}</span>
                                    <button
                                        type="button"
                                        @click="refreshCaptcha"
                                        :disabled="refreshingCaptcha"
                                        class="text-gray-400 hover:text-red-500 transition-colors cursor-pointer disabled:opacity-50"
                                        title="Gerar novo desafio"
                                        data-testid="captcha-refresh-btn"
                                    >
                                        <i :class="['fas', refreshingCaptcha ? 'fa-spinner fa-spin' : 'fa-rotate']"></i>
                                    </button>
                                </div>
                                <input
                                    id="captcha_answer"
                                    v-model="form.captcha_answer"
                                    type="text"
                                    inputmode="numeric"
                                    pattern="-?\d+"
                                    required
                                    autocomplete="off"
                                    class="w-24 px-3 py-3 bg-gray-700/50 border border-gray-600 text-white text-center placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors text-sm rounded-lg"
                                    placeholder="?"
                                    data-testid="captcha-input"
                                />
                            </div>
                            <div v-if="form.errors.captcha_answer" class="mt-1 text-red-400 text-sm" data-testid="captcha-error">{{ form.errors.captcha_answer }}</div>
                            <div v-else-if="form.errors.captcha_token" class="mt-1 text-red-400 text-sm">{{ form.errors.captcha_token }}</div>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            data-testid="login-submit-btn"
                            :class="[
                                'w-full py-3 font-semibold transition-all duration-300 cursor-pointer whitespace-nowrap rounded-lg',
                                form.processing
                                    ? 'bg-gray-600 text-gray-300 cursor-not-allowed'
                                    : 'bg-red-600 hover:bg-red-700 text-white hover:shadow-lg hover:shadow-red-500/25'
                            ]"
                        >
                            <span v-if="form.processing" class="flex items-center justify-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Entrando...
                            </span>
                            <span v-else class="flex items-center justify-center">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Entrar
                            </span>
                        </button>
                    </form>

                </div>

                <!-- Security Notice -->
                <div class="mt-6 text-center">
                    <div class="flex items-center justify-center text-sm text-gray-400">
                        <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                        <span>Seus dados estão protegidos com criptografia SSL</span>
                    </div>
                </div>
            </div>
        </main>

        <!-- Background Elements -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-red-600/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-blue-600/5 rounded-full blur-3xl"></div>
        </div>

        <!-- Forgot Password Modal -->
        <div v-if="showForgotModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm">
            <div class="bg-gradient-to-b from-gray-800/90 to-gray-900/90 p-8 border border-gray-700 rounded-lg max-w-md w-full mx-4">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold mb-2">Recuperar Senha</h2>
                    <p class="text-gray-300 text-sm">Digite seu e-mail para receber as instruções</p>
                </div>
                
                <form @submit.prevent="handlePasswordReset" class="space-y-4">
                    <div>
                        <input
                            v-model="resetEmail"
                            type="email"
                            required
                            class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors text-sm rounded-lg"
                            placeholder="seu@email.com"
                            data-testid="reset-email-input"
                        />
                    </div>

                    <div v-if="resetMessage" class="p-3 rounded-lg bg-green-500/15 border border-green-500/40 text-green-200 text-sm" data-testid="reset-success">
                        {{ resetMessage }}
                    </div>
                    <div v-if="resetError" class="p-3 rounded-lg bg-red-500/15 border border-red-500/40 text-red-200 text-sm" data-testid="reset-error">
                        {{ resetError }}
                    </div>

                    <div class="flex space-x-3">
                        <button
                            type="button"
                            @click="closeForgotModal"
                            data-testid="reset-cancel-btn"
                            class="flex-1 py-3 bg-gray-600 hover:bg-gray-700 text-white font-semibold transition-colors cursor-pointer whitespace-nowrap rounded-lg"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            :disabled="isResetting"
                            data-testid="reset-submit-btn"
                            :class="[
                                'flex-1 py-3 font-semibold transition-colors cursor-pointer whitespace-nowrap rounded-lg',
                                isResetting
                                    ? 'bg-gray-600 text-gray-300 cursor-not-allowed'
                                    : 'bg-red-600 hover:bg-red-700 text-white'
                            ]"
                        >
                            <span v-if="isResetting">Enviando...</span>
                            <span v-else>Enviar</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-inter {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

/* Form validation styles */
input:invalid:not(:focus):not(:placeholder-shown) {
    border-color: #EF4444;
}

input:valid:not(:focus):not(:placeholder-shown) {
    border-color: #10B981;
}

/* Loading animation */
@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.fa-spin {
    animation: spin 1s linear infinite;
}

/* Background blur effects */
.blur-3xl {
    filter: blur(64px);
}

/* Smooth transitions */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

/* Focus states */
input:focus,
button:focus {
    outline: none;
}

/* Hover effects */
button:not(:disabled):hover {
    transform: translateY(-1px);
}

button:disabled {
    transform: none;
}

/* Modal backdrop */
.backdrop-blur-sm {
    backdrop-filter: blur(4px);
}
</style>
