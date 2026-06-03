<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Confirmar Contraseña | Guayaba" />

    <div class="guayaba-layout">
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute top-1/4 -left-20 w-[400px] h-[400px] bg-[#E85D75]/20 blur-[100px] rounded-full" />
            <div class="absolute bottom-1/4 -right-20 w-[400px] h-[400px] bg-[#2D6A4F]/15 blur-[100px] rounded-full" />
        </div>

        <div class="guayaba-card">
            
            <div class="guayaba-logo-box">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>

            <h2 class="guayaba-title">Zona Segura</h2>
            <p class="guayaba-subtitle">Esta es un área protegida. Por favor, confirma tu identidad antes de continuar.</p>

            <form @submit.prevent="submit" class="w-full space-y-6">
                
                <div class="w-full">
                    <label for="password" class="guayaba-label">Contraseña</label>
                    
                    <div class="relative w-full">
                        <input 
                            id="password" 
                            :type="showPassword ? 'text' : 'password'" 
                            v-model="form.password" 
                            @input="form.clearErrors('password')"
                            required 
                            autofocus
                            class="guayaba-input !pr-12 tracking-widest"
                            placeholder="••••••••"
                        >
                        <button 
                            type="button" 
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none transition-colors"
                        >
                            <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div v-if="form.errors.password" class="guayaba-error">{{ form.errors.password }}</div>
                </div>

                <div class="pt-2">
                    <button type="submit" :disabled="form.processing" class="guayaba-btn-primary">
                        {{ form.processing ? 'Comprobando...' : 'Confirmar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>