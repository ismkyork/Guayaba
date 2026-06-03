<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { usePasswordToggle } from '@/Composables/usePasswordToggle';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// Importamos la lógica del ojito desde nuestro composable
const { showPassword, inputType, togglePassword } = usePasswordToggle();

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

const hasErrors = computed(() => Object.keys(form.errors).length > 0);
</script>

<template>
    <Head title="Log in | Guayaba" />

    <div class="guayaba-layout">
        
       <Link 
            :href="route('landing')" 
            class="absolute top-6 left-6 sm:top-10 sm:left-10 flex items-center gap-2 text-slate-500 hover:text-[#E85D75] font-bold text-xs uppercase tracking-widest transition-colors z-50"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Volver al inicio
        </Link>

        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute top-1/4 -left-20 w-[400px] h-[400px] bg-[#E85D75]/20 blur-[100px] rounded-full" />
            <div class="absolute bottom-1/4 -right-20 w-[400px] h-[400px] bg-[#2D6A4F]/15 blur-[100px] rounded-full" />
        </div>

        <div v-if="status" class="mb-4 text-sm font-bold text-[#2D6A4F] bg-emerald-50 border-2 border-emerald-200 px-4 py-2">
            {{ status }}
        </div>

        <div class="relative w-full max-w-[420px] p-[4px] bg-slate-300 overflow-hidden shadow-xl shadow-slate-200">
            
            <div 
                v-if="form.processing || hasErrors"
                class="absolute inset-0"
                :class="{
                    'animated-border-green': form.processing,
                    'animated-border-red': hasErrors && !form.processing
                }"
            ></div>

            <div class="relative bg-white w-full h-full p-8 sm:p-10 z-10 flex flex-col items-center">
                
                <div class="guayaba-logo-box">
                    G
                </div>

                <h2 class="guayaba-title">
                    Bienvenido de vuelta
                </h2>
                <p class="guayaba-subtitle">
                    Inicia sesión para acceder al marketplace
                </p>

                <form @submit.prevent="submit" class="w-full space-y-6">
                    
                    <div class="w-full">
                        <label for="email" class="guayaba-label">
                            Correo Electrónico
                        </label>
                        <input 
                            id="email" 
                            type="email" 
                            v-model="form.email" 
                            @input="form.clearErrors('email')"
                            required 
                            autofocus 
                            class="guayaba-input"
                            placeholder="tu@correo.com"
                        >
                        <div v-if="form.errors.email" class="guayaba-error">{{ form.errors.email }}</div>
                    </div>

                    <div class="w-full">
                        <label for="password" class="guayaba-label">
                            Contraseña
                        </label>
                        <div class="relative w-full">
                            <input 
                                id="password" 
                                :type="inputType" 
                                v-model="form.password" 
                                @input="form.clearErrors('password')"
                                required 
                                class="guayaba-input !pr-12 tracking-widest"
                                placeholder="••••••••"
                            >
                            <button 
                                type="button" 
                                @click="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none transition-colors"
                            >
                                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div v-if="form.errors.password" class="guayaba-error">{{ form.errors.password }}</div>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" v-model="form.remember" class="w-4 h-4 border-2 border-slate-300 rounded-none text-[#E85D75] focus:ring-[#E85D75] transition-colors">
                            <span class="ms-2 text-sm font-medium text-slate-600">Recordarme</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="guayaba-btn-primary"
                        >
                            {{ form.processing ? 'Verificando...' : 'Iniciar Sesión' }}
                        </button>
                    </div>

                    <div class="pt-4 text-center flex flex-col gap-3 border-t-2 border-slate-100 mt-6">
                        <p class="text-sm font-medium text-slate-600 mt-4">
                            ¿No tienes cuenta? 
                            <Link :href="route('register')" class="text-[#E85D75] font-bold hover:text-[#D94F6A] transition-colors">
                                Crea una
                            </Link>
                        </p>
                        
                        <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs font-bold text-slate-400 hover:text-[#E85D75] uppercase tracking-widest transition-colors">
                            ¿Olvidaste tu contraseña?
                        </Link>
                    </div>
                </form>

            </div>
        </div>
    </div>
</template>

<style scoped>
@property --border-angle {
    syntax: "<angle>";
    inherits: true;
    initial-value: 0turn;
}

/* Animación VERDE: Acelerada a 0.8s */
.animated-border-green {
    background-image: conic-gradient(
        from var(--border-angle),
        transparent 50%,
        #2D6A4F 80%,
        #4ade80 100% 
    );
    animation: spin-glow 0.8s linear infinite;
}

/* Animación ROJA: Acelerada a 0.8s */
.animated-border-red {
    background-image: conic-gradient(
        from var(--border-angle),
        transparent 50%,
        #E85D75 80%,
        #fb7185 100%
    );
    animation: spin-glow 0.8s linear infinite;
}

@keyframes spin-glow {
    0% {
        --border-angle: 0turn;
    }
    100% {
        --border-angle: 1turn;
    }
}
</style>