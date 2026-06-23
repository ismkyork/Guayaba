<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

// Interruptor de edición
const isEditing = ref(false);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

// Controladores de visibilidad
const showCurrentPassword = ref(false);
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

// Validaciones individuales de la nueva contraseña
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

const updatePassword = () => {
    if (passwordScore.value < 4) {
        form.setError('password', 'La contraseña debe cumplir con todos los requisitos.');
        return;
    }

    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            isEditing.value = false; // Cerramos el formulario al tener éxito
        },
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
};

const cancelEdit = () => {
    form.reset();
    form.clearErrors();
    isEditing.value = false;
};
</script>

<template>
    <section class="mb-8">
        <header class="mb-8">
            <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900 border-b-2 border-slate-100 pb-4">Seguridad de la Cuenta</h2>
            <p class="mt-2 text-sm text-slate-500 font-medium">Gestiona tu contraseña y el acceso a tu cuenta.</p>
        </header>

        <div class="bg-white border-2 border-slate-200 shadow-sm flex flex-col">
            
            <div v-if="!isEditing" class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="block text-xs font-bold text-slate-900 uppercase tracking-widest mb-1">Contraseña de acceso</span>
                        <p class="text-xs font-medium text-slate-500 mb-4">Asegúrate de que tu cuenta use una contraseña larga y aleatoria.</p>
                        <span class="font-medium text-slate-900 tracking-[0.25em] text-xl opacity-50">••••••••••••</span>
                    </div>
                    <button @click="isEditing = true" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 text-xs font-bold uppercase tracking-widest transition-colors border-2 border-transparent shrink-0">
                        Cambiar
                    </button>
                </div>
            </div>

            <form v-else @submit.prevent="updatePassword" class="bg-slate-50 p-6 border-t-2 border-slate-100 space-y-6">
                
                <div class="w-full">
                    <label for="current_password" class="guayaba-label">Contraseña Actual</label>
                    <div class="relative w-full">
                        <input 
                            id="current_password" ref="currentPasswordInput" :type="showCurrentPassword ? 'text' : 'password'" 
                            v-model="form.current_password" autocomplete="current-password"
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        <button type="button" @click="showCurrentPassword = !showCurrentPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showCurrentPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div v-if="form.errors.current_password" class="guayaba-error">{{ form.errors.current_password }}</div>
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
                            id="password" ref="passwordInput" :type="showPassword ? 'text' : 'password'" 
                            v-model="form.password" @input="form.clearErrors('password')" autocomplete="new-password" maxlength="16"
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    <div class="h-1.5 w-full bg-slate-200 mt-3 relative overflow-hidden">
                        <div class="absolute top-0 left-0 h-full transition-all duration-300 ease-out"
                            :class="{ 'w-0': passwordScore === 0, 'w-1/4 bg-[#E85D75]': passwordScore === 1, 'w-2/4 bg-orange-500': passwordScore === 2, 'w-3/4 bg-amber-500': passwordScore === 3, 'w-full bg-[#2D6A4F]': passwordScore === 4 }">
                        </div>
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
                            id="password_confirmation" :type="showPasswordConfirmation ? 'text' : 'password'" 
                            v-model="form.password_confirmation" @input="form.clearErrors('password_confirmation')" autocomplete="new-password" maxlength="16"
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

                <div class="flex justify-end items-center gap-4 mt-6">
                    <button type="button" @click="cancelEdit" class="text-xs font-bold text-slate-500 uppercase tracking-widest hover:text-slate-800 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" class="guayaba-btn-primary w-auto !py-2.5 !px-6" :disabled="form.processing || passwordScore < 4">
                        {{ form.processing ? 'Guardando...' : 'Guardar Contraseña' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</template>