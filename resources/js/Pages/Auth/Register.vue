<script setup>
import { computed, onMounted, ref } from 'vue';
import logoGuayaba from '@/Assets/guayabalogo.png';
import { Head, Link, useForm } from '@inertiajs/vue3';

// Importamos nuestro UI Kit autolimpiable
import FormInput from '@/Components/Forms/FormInput.vue';
import FormPassword from '@/Components/Forms/FormPassword.vue';
import FormSelect from '@/Components/Forms/FormSelect.vue';

// Composables y helpers
import { usePasswordSecurity } from '@/Composables/usePasswordSecurity';
import { filterLettersOnly } from '@/Composables/textHelpers';

const form = useForm({
    name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role_id: 3, 
    invitation_token: null,
    company_name: '',
    industry: '',
    // CAMBIADO: Ahora nace siendo 
    client_type: 'company', 
    description: ''
});

const isInvited = ref(false);
const isClient = computed(() => Number(form.role_id) === 2);

const roleOptions = [
    { value: 3, label: 'Squad / Developer' },
    { value: 2, label: 'Empresa / Cliente' }
];

const clientTypeOptions = [
    { value: 'company', label: 'Empresa / Organización (Startup, Agencia, etc.)' },
    { value: 'individual', label: 'Particular / Emprendedor Independiente' }
];

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const invitedEmail = params.get('email');
    const token = params.get('invitation_token');

    if (invitedEmail && token){
        form.email = invitedEmail;
        form.invitation_token = token;
        form.role_id = 3;
        isInvited.value = true;
    }
});

// =========================================================
// SANITIZADORES PUROS (Se los inyectamos como prop al input)
// =========================================================
const cleanText = (val) => filterLettersOnly(val);
const cleanEmailRegex = (val) => val.replace(/[^a-zA-Z0-9!#$%&'*+\-/=?^_`{|}~.@]/g, '');

const passwordRef = computed(() => form.password);
const { reqLength, reqUpper, reqNumber, reqSymbol, passwordScore, strengthLabel } = usePasswordSecurity(passwordRef);

// Validador estricto de formato Gmail para el submit:
const isEmailFormatValid = () => {
    const parts = form.email.split('@');
    if (parts.length !== 2) return { valid: false, msg: 'El correo debe contener un @.' };

    const localPart = parts[0];
    const domainPart = parts[1];

    if (localPart.length < 6 || localPart.length > 30) return { valid: false, msg: 'Tu usuario de correo debe tener entre 6 y 30 caracteres.' };
    if (!/^[a-zA-Z0-9.]+$/.test(localPart)) return { valid: false, msg: 'Solo se permiten letras (a-z), números (0-9) y puntos (.).' };
    if (localPart.endsWith('.')) return { valid: false, msg: 'El último carácter antes del @ debe ser una letra o número.' };
    if (localPart.startsWith('.')) return { valid: false, msg: 'El correo no puede empezar con un punto.' };
    if (!/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(domainPart)) return { valid: false, msg: 'El dominio del correo no es válido.' };

    return { valid: true, msg: '' };
};

const isPasswordValidAndMatching = computed(() => {
    return passwordScore.value === 4 && form.password === form.password_confirmation && form.password !== '';
});

const submit = () => {
    const emailCheck = isEmailFormatValid();
    if (!emailCheck.valid) {
        form.setError('email', emailCheck.msg);
        return;
    }

    if (passwordScore.value < 4) {
        form.setError('password', 'La contraseña no cumple con los requisitos.');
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
        
       <Link :href="route('landing')" class="absolute top-6 left-6 sm:top-10 sm:left-10 flex items-center gap-2 text-slate-500 hover:text-[#E85D75] font-bold text-xs uppercase tracking-widest transition-colors z-50">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Volver al inicio
        </Link>
        
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10 fixed">
            <div class="absolute top-0 -left-20 w-[500px] h-[500px] bg-[#E85D75]/20 blur-[120px] rounded-full" />
            <div class="absolute bottom-0 -right-20 w-[500px] h-[500px] bg-[#2D6A4F]/15 blur-[120px] rounded-full" />
        </div>

        <div class="guayaba-card !max-w-[500px] mt-10 transition-all duration-300">
            
                    <div class="w-20 h-20 mb-7 flex items-center justify-center shrink-0">
                        <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain" />
                    </div>
            <h2 class="guayaba-title">Crea tu cuenta</h2>
            <p class="guayaba-subtitle">Únete a Guayaba como Empresa o Squad</p>

            <form @submit.prevent="submit" class="w-full space-y-6">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full">
                    <FormInput 
                        id="name" label="Nombre" v-model="form.name" 
                        :sanitizer="cleanText" @input="form.clearErrors('name')" 
                        :error="form.errors.name" required autofocus maxlength="80" 
                    />
                    <FormInput 
                        id="last_name" label="Apellido" v-model="form.last_name" 
                        :sanitizer="cleanText" @input="form.clearErrors('last_name')" 
                        :error="form.errors.last_name" required maxlength="80" 
                    />
                </div>

                <FormInput 
                    id="email" type="email" label="Correo Electrónico" v-model="form.email" 
                    :sanitizer="cleanEmailRegex" @input="form.clearErrors('email')" 
                    :error="form.errors.email" required maxlength="254" placeholder="tu@correo.com" 
                    :readonly="isInvited" :disabled="isInvited"
                >
                    <template #topRight v-if="isInvited">
                        <span class="text-[10px] uppercase font-bold tracking-widest text-[#2D6A4F]">
                            Vinculado a invitación
                        </span>
                    </template>
                </FormInput>

                <FormSelect 
                    id="role" label="Tipo de Cuenta" v-model="form.role_id" 
                    :options="roleOptions" :error="form.errors.role_id" 
                    :disabled="isInvited" @change="form.clearErrors('role_id')" 
                />

                <div v-if="isClient" class="w-full space-y-6 pt-2 animate-in fade-in duration-300">
                    
                    <div class="flex items-center gap-3">
                        <div class="h-[2px] flex-1 bg-slate-100"></div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Datos Institucionales</span>
                        <div class="h-[2px] flex-1 bg-slate-100"></div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full">
                        <FormInput id="company_name" label="Nombre de la Empresa" v-model="form.company_name" @input="form.clearErrors('company_name')" :error="form.errors.company_name" :required="isClient" placeholder="Ej: TechCorp S.A." />
                        <FormSelect id="client_type" label="Tipo de Entidad" v-model="form.client_type" :options="clientTypeOptions" :error="form.errors.client_type" />
                    </div>

                    <FormInput id="industry" label="Sector / Industria" v-model="form.industry" @input="form.clearErrors('industry')" :error="form.errors.industry" :required="isClient" placeholder="Ej: Fintech, E-commerce, Salud..." />

                    <div class="w-full">
                        <label for="description" class="guayaba-label">Descripción de la Empresa</label>
                        <textarea id="description" v-model="form.description" @input="form.clearErrors('description')" rows="3" placeholder="¿A qué se dedica tu empresa y qué proyectos de software planean buscar?" class="guayaba-input w-full py-3 text-sm leading-relaxed"></textarea>
                        <div v-if="form.errors.description" class="guayaba-error mt-1">{{ form.errors.description }}</div>
                    </div>

                </div>

                <FormPassword id="password" label="Contraseña" v-model="form.password" :error="form.errors.password">
                    <template #topRight>
                        <span v-if="form.password" class="text-[10px] uppercase font-bold tracking-widest transition-colors" :class="{'text-[#E85D75]': passwordScore === 1, 'text-orange-500': passwordScore === 2, 'text-amber-500': passwordScore === 3, 'text-[#2D6A4F]': passwordScore === 4}">
                            {{ strengthLabel }}
                        </span>
                    </template>

                    <template #bottom>
                        <div class="h-1.5 w-full bg-slate-200 mt-3 relative overflow-hidden">
                            <div class="absolute top-0 left-0 h-full transition-all duration-300 ease-out" :class="{ 'w-0': passwordScore === 0, 'w-1/4 bg-[#E85D75]': passwordScore === 1, 'w-2/4 bg-orange-500': passwordScore === 2, 'w-3/4 bg-amber-500': passwordScore === 3, 'w-full bg-[#2D6A4F]': passwordScore === 4 }"></div>
                        </div>

                        <ul class="text-[11px] text-slate-400 mt-3 space-y-1 font-semibold uppercase tracking-wider">
                            <li class="flex items-center gap-1.5" :class="reqLength ? 'text-[#2D6A4F]' : ''"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqLength"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>Entre 8 y 16 caracteres</li>
                            <li class="flex items-center gap-1.5" :class="reqUpper ? 'text-[#2D6A4F]' : ''"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqUpper"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>Al menos una mayúscula</li>
                            <li class="flex items-center gap-1.5" :class="reqNumber ? 'text-[#2D6A4F]' : ''"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqNumber"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>Al menos un número</li>
                            <li class="flex items-center gap-1.5" :class="reqSymbol ? 'text-[#2D6A4F]' : ''"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" v-if="reqSymbol"/><circle cx="12" cy="12" r="4" fill="currentColor" v-else/></svg>Al menos un símbolo (!@#$...)</li>
                        </ul>
                    </template>
                </FormPassword>

                <FormPassword id="password_confirmation" label="Confirmar Contraseña" v-model="form.password_confirmation" :error="form.errors.password_confirmation">
                    <template #innerRight v-if="isPasswordValidAndMatching">
                        <div class="absolute inset-y-0 right-10 flex items-center pr-2">
                            <svg class="w-5 h-5 text-[#00ff41] filter drop-shadow-[0_0_6px_rgba(0,255,65,0.8)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </template>
                </FormPassword>

                <div class="pt-4">
                    <button type="submit" :disabled="form.processing || passwordScore < 4" class="guayaba-btn-primary">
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

<style scoped>
.animate-in { animation: animate-in 0.3s ease-out; }
@keyframes animate-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>