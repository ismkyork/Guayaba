<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

// Importamos nuestras utilidades y composables
import { usePasswordToggle } from '@/Composables/usePasswordToggle';
import { usePasswordSecurity } from '@/Composables/usePasswordSecurity';
import { filterLettersOnly } from '@/Composables/textHelpers';


const form = useForm({
    name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role_id: 3,
    invitation_token: null
});

//Variable para saber si se bloquea la interfaz
const isInvited = ref(false);

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const invitedEmail = params.get('email');
    const token = params.get('invitation_token');

    if (invitedEmail && token){
        //Se rellena el formulario
        form.email = invitedEmail;
        form.invitation_token = token;
        form.role_id = 3;

        isInvited.value = true;
    }
})



// Composable para alternar visibilidad de las contraseñas
const { 
    showPassword: showPwd, 
    inputType: inputTypePwd, 
    togglePassword: togglePwd 
} = usePasswordToggle();

const { 
    showPassword: showConfirmPwd, 
    inputType: inputTypeConfirmPwd, 
    togglePassword: toggleConfirmPwd 
} = usePasswordToggle();

// Composable para la seguridad de la contraseña
const passwordRef = computed(() => form.password);
const { 
    reqLength, reqUpper, reqNumber, reqSymbol, passwordScore, strengthLabel 
} = usePasswordSecurity(passwordRef);

// Limpiar letras para Nombre y Apellido
const handleNameInput = (field) => {
    form[field] = filterLettersOnly(form[field]);
    form.clearErrors(field);
};

// NUEVO: Filtro en tiempo real para el Correo (Bloquea espacios, ñ, acentos, etc.)
const handleEmailInput = () => {
    // Permite solo letras, números y los caracteres especiales específicos de la imagen
    form.email = form.email.replace(/[^a-zA-Z0-9!#$%&'*+\-/=?^_`{|}~.@]/g, '');
    form.clearErrors('email');
};

// NUEVO: Validador estricto de formato de correo (Puntos, guiones y longitud)
// NUEVO: Validador estricto con las reglas de Gmail
const isEmailFormatValid = () => {
    const parts = form.email.split('@');
    
    if (parts.length !== 2) return { valid: false, msg: 'El correo debe contener un @.' };

    const localPart = parts[0];
    const domainPart = parts[1];

    // Regla 1: Longitud entre 6 y 30
    if (localPart.length < 6 || localPart.length > 30) {
        return { valid: false, msg: 'Tu nombre de usuario debe tener entre 6 y 30 caracteres de largo.' };
    }

    // Regla 2: Solo letras, números y puntos
    const localPartRegex = /^[a-zA-Z0-9.]+$/;
    if (!localPartRegex.test(localPart)) {
        return { valid: false, msg: 'Solo se permiten letras (a-z), números (0-9) y puntos (.).' };
    }

    // Regla 3: El último caracter NO puede ser un punto (La nueva restricción que pediste)
    if (localPart.endsWith('.')) {
        return { valid: false, msg: 'Lo sentimos, el último carácter de tu nombre de usuario debe ser una letra (a-z) o número (0-9) ASCII.' };
    }

    // Opcional pero recomendado por Google: Tampoco dejar que empiece con un punto
    if (localPart.startsWith('.')) {
        return { valid: false, msg: 'Lo sentimos, el primer carácter de tu nombre de usuario debe ser una letra (a-z) o número (0-9) ASCII.' };
    }

    // Regla 4: Dominio válido
    const domainRegex = /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!domainRegex.test(domainPart)) {
        return { valid: false, msg: 'El dominio del correo no es válido.' };
    }

    return { valid: true, msg: '' };
};

// Verifica si todo coincide y es seguro
const isPasswordValidAndMatching = computed(() => {
    return passwordScore.value === 4 && 
           form.password === form.password_confirmation && 
           form.password !== '';
});

const submit = () => {
    // Validar formato estricto del correo antes de enviar
    if (!isEmailFormatValid()) {
        form.setError('email', 'El correo ingresado no tiene un formato válido.');
        return;
    }

    if (passwordScore.value < 4) {
        form.setError('password', 'La contraseña debe cumplir con todos los requisitos.');
        return;
    }
    
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Registro | Guayaba" />

    <div class="guayaba-layout py-10 overflow-y-auto">
        
       <Link 
            :href="route('landing')" 
            class="absolute top-6 left-6 sm:top-10 sm:left-10 flex items-center gap-2 text-slate-500 hover:text-[#E85D75] font-bold text-xs uppercase tracking-widest transition-colors z-50"
            >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Volver al inicio
        </Link>
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10 fixed">
            <div class="absolute top-0 -left-20 w-[500px] h-[500px] bg-[#E85D75]/20 blur-[120px] rounded-full" />
            <div class="absolute bottom-0 -right-20 w-[500px] h-[500px] bg-[#2D6A4F]/15 blur-[120px] rounded-full" />
        </div>

        <div class="guayaba-card !max-w-[480px] mt-10">
            
            <div class="guayaba-logo-box">
                G
            </div>

            <h2 class="guayaba-title">Crea tu cuenta</h2>
            <p class="guayaba-subtitle">Únete a Guayaba como Empresa o Squad</p>

            <form @submit.prevent="submit" class="w-full space-y-6">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full">
                    <div class="w-full">
                        <label for="name" class="guayaba-label">Nombre</label>
                        <input 
                            id="name" type="text" v-model="form.name" @input="handleNameInput('name')" required autofocus maxlength="80"
                            class="guayaba-input"
                        >
                        <div v-if="form.errors.name" class="guayaba-error">{{ form.errors.name }}</div>
                    </div>

                    <div class="w-full">
                        <label for="last_name" class="guayaba-label">Apellido</label>
                        <input 
                            id="last_name" type="text" v-model="form.last_name" @input="handleNameInput('last_name')" required maxlength="80"
                            class="guayaba-input"
                        >
                        <div v-if="form.errors.last_name" class="guayaba-error">{{ form.errors.last_name }}</div>
                    </div>
                </div>

                <div class="w-full">
                    <div class="flex justify-between items-end mb-1">
                        <label for="email" class="guayaba-label !mb-0">Correo Electrónico</label>
                        <span v-if="isInvited" class="text-[10px] uppercase font-bold tracking-widest text-[#2D6A4F]">
                            Vinculado a invitación
                        </span>
                    </div>
                    <input 
                        id="email" type="email" v-model="form.email" @input="handleEmailInput" required maxlength="254"
                        class="guayaba-input" placeholder="tu@correo.com"
                        :readonly="isInvited"
                        :class="{ 'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed': isInvited }"
                    >
                    <div v-if="form.errors.email" class="guayaba-error">{{ form.errors.email }}</div>
                </div>

                <div class="w-full">
                    <label for="role" class="guayaba-label">Tipo de Cuenta</label>
                    <div class="relative">
                        <select 
                            id="role" v-model="form.role_id" @change="form.clearErrors('role_id')" required 
                            class="guayaba-select"
                            :disabled="isInvited"
                            :class="{ 'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed': isInvited }"
                        >
                            <option value="2">Empresa / Cliente</option>
                            <option value="3">Squad / Developer</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div v-if="form.errors.role_id" class="guayaba-error">{{ form.errors.role_id }}</div>
                </div>

                <div class="w-full">
                    <div class="flex justify-between items-end mb-2">
                        <label for="password" class="guayaba-label !mb-0">Contraseña</label>
                        <span v-if="form.password" class="text-[10px] uppercase font-bold tracking-widest transition-colors" :class="{'text-[#E85D75]': passwordScore === 1, 'text-orange-500': passwordScore === 2, 'text-amber-500': passwordScore === 3, 'text-[#2D6A4F]': passwordScore === 4}">
                            {{ strengthLabel }}
                        </span>
                    </div>
                    
                    <div class="relative w-full">
                        <input 
                            id="password" :type="inputTypePwd" v-model="form.password" @input="form.clearErrors('password')" required maxlength="16"
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        <button type="button" @click="togglePwd" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showPwd" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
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
                            id="password_confirmation" :type="inputTypeConfirmPwd" v-model="form.password_confirmation" @input="form.clearErrors('password_confirmation')" required maxlength="16"
                            class="guayaba-input !pr-12 tracking-widest" placeholder="••••••••"
                        >
                        
                        <div v-if="isPasswordValidAndMatching" class="absolute inset-y-0 right-10 flex items-center pr-2">
                            <svg class="w-5 h-5 text-[#00ff41] filter drop-shadow-[0_0_6px_rgba(0,255,65,0.8)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>

                        <button type="button" @click="toggleConfirmPwd" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg v-if="!showConfirmPwd" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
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
                        {{ form.processing ? 'Creando cuenta...' : 'Registrarse' }}
                    </button>
                </div>

                <div class="pt-2 text-center border-t-2 border-slate-100 mt-6">
                    <p class="text-sm font-medium text-slate-600 mt-4">
                        ¿Ya tienes una cuenta? <Link :href="route('login')" class="text-[#E85D75] font-bold hover:text-[#D94F6A] transition-colors">Inicia sesión</Link>
                    </p>
                </div>
            </form>
        </div>
    </div>
</template>