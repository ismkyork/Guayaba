<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'), {
        onFinish: () => form.reset('email'),
    });
};
</script>

<template>
    <Head title="Recuperar Contraseña | Guayaba" />

    <div class="guayaba-layout">
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute top-1/4 -left-20 w-[400px] h-[400px] bg-[#E85D75]/20 blur-[100px] rounded-full" />
            <div class="absolute bottom-1/4 -right-20 w-[400px] h-[400px] bg-[#2D6A4F]/15 blur-[100px] rounded-full" />
        </div>

        <div class="guayaba-card">
            
            <div class="guayaba-logo-box">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4v-3l8.44-8.44A6 6 0 0115 7h0z"></path></svg>
            </div>

            <h2 class="guayaba-title">Recuperar Contraseña</h2>
            
            <p class="guayaba-subtitle">
                ¿Olvidaste tu contraseña? No hay problema. Déjanos tu correo y te enviaremos un enlace para crear una nueva.
            </p>

            <div 
                v-if="status" 
                class="mb-6 w-full text-sm font-bold text-[#2D6A4F] bg-emerald-50 border-2 border-emerald-200 px-4 py-3 text-center"
            >
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="w-full space-y-6">
                
                <div class="w-full">
                    <label for="email" class="guayaba-label">Correo Electrónico</label>
                    <input 
                        id="email" 
                        type="email" 
                        class="guayaba-input"
                        v-model="form.email" 
                        @input="form.clearErrors('email')"
                        required 
                        autofocus 
                        placeholder="tu@correo.com"
                    >
                    <div v-if="form.errors.email" class="guayaba-error">{{ form.errors.email }}</div>
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="guayaba-btn-primary"
                    >
                        {{ form.processing ? 'Enviando...' : 'Enviar Enlace' }}
                    </button>
                </div>

                <div class="pt-2 text-center border-t-2 border-slate-100 mt-6">
                    <Link 
                        :href="route('login')" 
                        class="text-xs font-bold text-slate-400 hover:text-[#E85D75] uppercase tracking-widest transition-colors mt-4 inline-block"
                    >
                        Volver al inicio de sesión
                    </Link>
                </div>

            </form>
        </div>
    </div>
</template>