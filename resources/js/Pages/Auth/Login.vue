<script setup>
import { computed } from 'vue';
import logoGuayaba from '@/Assets/guayabalogo.png';
import { Head, Link, useForm } from '@inertiajs/vue3';

// 1. Importamos los componentes 
import FormInput from '@/Components/Forms/FormInput.vue';
import FormPassword from '@/Components/Forms/FormPassword.vue';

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
                
                    <div class="w-20 h-20 mb-7 flex items-center justify-center shrink-0">
                        <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain" />
                    </div>


                <h2 class="guayaba-title">
                    Bienvenido de vuelta
                </h2>
                <p class="guayaba-subtitle">
                    Inicia sesión para acceder al marketplace
                </p>

                <form @submit.prevent="submit" class="w-full space-y-6">
                    
                    <!-- CAMPO 1: CORREO -->
                    <FormInput 
                        id="email"
                        type="email"
                        label="Correo Electrónico"
                        v-model="form.email"
                        :error="form.errors.email"
                        placeholder="tu@correo.com"
                        required autofocus 
                    />

                    <!-- CAMPO 2: CONTRASEÑA  -->
                    <FormPassword 
                        id="password"
                        label="Contraseña"
                        v-model="form.password"
                        :error="form.errors.password"
                    />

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

.animated-border-green {
    background-image: conic-gradient(
        from var(--border-angle),
        transparent 50%,
        #2D6A4F 80%,
        #4ade80 100% 
    );
    animation: spin-glow 0.8s linear infinite;
}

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
    0% { --border-angle: 0turn; }
    100% { --border-angle: 1turn; }
}
</style>