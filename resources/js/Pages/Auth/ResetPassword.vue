<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

// Validaciones individuales de la contraseña
const reqLength = computed(() => form.password.length >= 8 && form.password.length <= 16);
const reqUpper = computed(() => /[A-Z]/.test(form.password));
const reqNumber = computed(() => /\d/.test(form.password));
const reqSymbol = computed(() => /[^a-zA-Z0-9\s]/.test(form.password));

// Cálculo de fuerza (0 a 4)
const passwordScore = computed(() => {
    let score = 0;
    if (form.password.length === 0) return 0;
    if (reqLength.value) score += 1;
    if (reqUpper.value) score += 1;
    if (reqNumber.value) score += 1;
    if (reqSymbol.value) score += 1;
    return score;
});

const strengthLabel = computed(() => {
    switch(passwordScore.value) {
        case 1: return 'Muy débil';
        case 2: return 'Débil';
        case 3: return 'Buena';
        case 4: return 'Fuerte';
        default: return '';
    }
});

// Verifica si la contraseña es 100% válida y coincide con la confirmación
const isPasswordValidAndMatching = computed(() => {
    return passwordScore.value === 4 && 
           form.password === form.password_confirmation && 
           form.password !== '';
});

const submit = () => {
    // Evitar envío si la contraseña no cumple todo
    if (passwordScore.value < 4) {
        form.setError('password', 'La contraseña debe cumplir con todos los requisitos.');
        return;
    }
    
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Restablecer Contraseña | Guayaba" />

    <div class="guayaba-layout">
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute top-1/4 -left-20 w-[400px] h-[400px] bg-[#E85D75]/20 blur-[100px] rounded-full" />
            <div class="absolute bottom-1/4 -right-20 w-[400px] h-[400px] bg-[#2D6A4F]/15 blur-[100px] rounded-full" />
        </div>

        <div class="guayaba-card !max-w-[480px]">
            
            <div class="guayaba-logo-box">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>

            <h2 class="guayaba-title">Nueva Contraseña</h2>
            <p class="guayaba-subtitle">
                Ingresa y confirma tu nueva contraseña para recuperar el acceso a tu cuenta.
            </p>

            <form @submit.prevent="submit" class="w-full space-y-6">
                
                <div class="w-full">
                    <label for="email" class="guayaba-label">Correo Electrónico</label>
                    <input 
                        id="email" type="email" v-model="form.email" @input="form.clearErrors('email')" required readonly
                        class="guayaba-input !bg-slate-50 !text-slate-500" 
                    >
                    <div v-if="form.errors.email" class="guayaba-error">{{ form.errors.email }}</div>
                </div>

                <div class="w-full">
                    <div class="flex justify-between items-end mb-2">
                        <label for="password" class="guayaba-label !mb-0">Nueva Contraseña</label>
                        <span v-if="form.password" class="text-[10px] uppercase font-bold tracking-widest transition-colors" :class="{'text-[#E85D75]': passwordScore === 1, 'text-orange-500': passwordScore === 2, 'text-amber-500': passwordScore === 3, 'text-[#2D6A4F]': passwordScore === 4}">
                            {{ strengthLabel }}
                        </span>
                    </div>
                    
                    <div class="relative w-full">
                        <input 
                            id="password" :type="showPassword ? 'text' : 'password'" v-model="form.password" @input="form.clearErrors('password')" required maxlength="16" autofocus
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    <div class="h-1.5 w-full bg-slate-200 mt-3 relative overflow-hidden">
                        <div 
                            class="absolute top-0 left-0 h-full transition-all duration-300 ease-out"
                            :class="{
                                'w-0': passwordScore === 0,
                                'w-1/4 bg-[#E85D75]': passwordScore === 1,
                                'w-2/4 bg-orange-500': passwordScore === 2,
                                'w-3/4 bg-amber-500': passwordScore === 3,
                                'w-full bg-[#2D6A4F]': passwordScore === 4
                            }"
                        ></div>
                    </div>

                    <ul class="text-[11px] text-slate-400 mt-3 space-y-1 font-semibold uppercase tracking-wider">
                        <li class="flex items-center gap-1.5 transition-colors" :class="reqLength ? 'text-[#2D6A4F]' : ''">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqLength"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>
                            Entre 8 y 16 caracteres
                        </li>
                        <li class="flex items-center gap-1.5 transition-colors" :class="reqUpper ? 'text-[#2D6A4F]' : ''">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqUpper"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>
                            Al menos una mayúscula
                        </li>
                        <li class="flex items-center gap-1.5 transition-colors" :class="reqNumber ? 'text-[#2D6A4F]' : ''">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqNumber"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>
                            Al menos un número
                        </li>
                        <li class="flex items-center gap-1.5 transition-colors" :class="reqSymbol ? 'text-[#2D6A4F]' : ''">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqSymbol"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>
                            Al menos un símbolo (!@#$...)
                        </li>
                    </ul>
                    <div v-if="form.errors.password" class="guayaba-error">{{ form.errors.password }}</div>
                </div>

                <div class="w-full">
                    <label for="password_confirmation" class="guayaba-label">Confirmar Contraseña</label>
                    <div class="relative w-full">
                        <input 
                            id="password_confirmation" :type="showPasswordConfirmation ? 'text' : 'password'" v-model="form.password_confirmation" @input="form.clearErrors('password_confirmation')" required maxlength="16"
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        
                        <div v-if="isPasswordValidAndMatching" class="absolute inset-y-0 right-10 flex items-center pr-2">
                            <svg class="w-5 h-5 text-[#00ff41] filter drop-shadow-[0_0_6px_rgba(0,255,65,0.8)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>

                        <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showPasswordConfirmation" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div v-if="form.errors.password_confirmation" class="guayaba-error">{{ form.errors.password_confirmation }}</div>
                </div>

                <div class="pt-4">
                    <button 
                        type="submit" :disabled="form.processing || passwordScore < 4"
                        class="guayaba-btn-primary"
                    >
                        {{ form.processing ? 'Restableciendo...' : 'Restablecer Contraseña' }}
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</template>