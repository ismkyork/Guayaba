<script setup>
import VerifyPartial from '@/Pages/Auth/Kyc/VerifyPartial.vue';
import { ref } from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';

const user = usePage().props.auth.user;

// Estados para controlar qué sección se está editando
const isEditingPhoto = ref(false);
const isEditingName = ref(false);
const isVerifyingKyc = ref(false); 

const fotoPreview = ref(null);

// Formulario 1: Fotografía
const photoForm = useForm({
    _method: 'patch', // Declaramos el método falso directamente aquí
    name: user.name,                 
    last_name: user.last_name || '',  
    email: user.email,                
    profile_photo: null, 
});

// Formulario 2: Nombres
const nameForm = useForm({
    name: user.name || '',
    last_name: user.last_name || '',
});

// Lógica de vista previa de la foto
const selectNewPhoto = (e) => {
    const file = e.target.files[0];
    if (file) {
        photoForm.profile_photo = file; // ¡CORREGIDO AQUÍ!
        fotoPreview.value = URL.createObjectURL(file);
    }
};

// Envío de la Fotografía 
// Envío de la Fotografía 
const submitPhoto = () => {
    photoForm.transform((data) => ({
        ...data,
        _method: 'patch', 
    })).post(route('profile.update'), {
        preserveScroll: true,
        forceFormData: true, // Obliga a Inertia a enviar el archivo correctamente
        onSuccess: () => { 
            isEditingPhoto.value = false; 
            console.log("¡Foto subida con éxito!");
        },
        onError: (errors) => {
            console.error("Laravel rechazó la petición. Motivo:", errors);
        }
    });
};

// Envío del Nombre y Apellido
const submitName = () => {
    nameForm.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => { isEditingName.value = false; }
    });
};

// Funciones para cancelar y restaurar valores
const cancelPhotoEdit = () => {
    photoForm.reset();
    photoForm.clearErrors();
    fotoPreview.value = null; // Limpiamos la vista previa
    isEditingPhoto.value = false;
};

const cancelNameEdit = () => {
    nameForm.reset();
    nameForm.clearErrors();
    isEditingName.value = false;
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900 border-b-2 border-slate-100 pb-4">Identidad</h2>
            <p class="mt-2 text-sm text-slate-500 font-medium">Actualiza cómo te ven las empresas y otros squads.</p>
        </header>

        <div class="bg-white border-2 border-slate-200 shadow-sm flex flex-col">
            
<<<<<<< Updated upstream
            <div>
                <span v-if="user.kyc_status === 'verified'" class="inline-flex items-center gap-2 px-4 py-2 bg-[#2D6A4F] text-white font-bold uppercase tracking-widest text-xs border-2 border-[#2D6A4F] shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    Verificado
                </span>

                <span v-else-if="user.kyc_status === 'pending'" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-400 text-slate-900 font-bold uppercase tracking-widest text-xs border-2 border-amber-500 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pendiente
                </span>

                <span v-else-if="user.kyc_status === 'rejected'" class="inline-flex items-center gap-2 px-4 py-2 bg-[#E85D75] text-white font-bold uppercase tracking-widest text-xs border-2 border-[#E85D75] shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Rechazado
                </span>

                <div v-else class="flex items-center gap-3">
                    <Link 
                        :href="route('kyc.verify')" 
                        class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold uppercase tracking-widest text-xs border-2 border-slate-800 transition-colors shadow-sm cursor-pointer"
                    >
                        Verificar Identidad
                    </Link>
                </div>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-8">
            
            <div class="flex flex-col sm:flex-row items-center gap-6 p-6 border-2 border-slate-200 bg-slate-50">
                <div class="w-32 h-32 bg-white border-2 border-slate-300 flex flex-col items-center justify-center overflow-hidden relative group shrink-0">
                    <img v-if="fotoPreview" :src="fotoPreview" class="w-full h-full object-cover">
                    <span v-else class="text-5xl font-black text-slate-300">{{ (form.name || 'U').charAt(0).toUpperCase() }}</span>
=======
            <!-- ==========================================
                 1. ESTADO KYC 
                 ========================================== -->
            <div class="border-b-2 border-slate-100">
                <div v-if="!isVerifyingKyc" class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-6 bg-slate-50/50">
                    <div>
                        <h3 class="font-bold text-slate-900 uppercase tracking-widest text-xs mb-1">Estado de Verificación (KYC)</h3>
                        <p class="text-sm text-slate-500 font-medium">Requerido para operar de forma segura en el marketplace.</p>
                    </div>
>>>>>>> Stashed changes
                    
                    <div>
                        <span v-if="user.kyc_verified == 1 || user.kyc_verified === true" class="inline-flex items-center gap-2 px-4 py-2 bg-[#2D6A4F] text-white font-bold uppercase tracking-widest text-xs border-2 border-[#2D6A4F] shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            Verificado
                        </span>

                        <div v-else class="flex items-center gap-3">
                            <button 
                                @click="isVerifyingKyc = true"
                                class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold uppercase tracking-widest text-xs border-2 border-slate-800 transition-colors shadow-sm cursor-pointer"
                            >
                                Verificar Identidad
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else class="p-6">
                    <VerifyPartial @cancel="isVerifyingKyc = false" />
                </div>
            </div>

            <!-- ==========================================
                 2. FOTO DE PERFIL (Summary-to-Edit)
                 ========================================== -->
           <div class="p-6 border-b-2 border-slate-100">
                <div v-if="!isEditingPhoto" class="flex justify-between items-start">
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 bg-white border-2 border-slate-300 flex items-center justify-center text-4xl font-black text-slate-300 uppercase shrink-0 overflow-hidden">
                            <img v-if="user.profile_photo" :src="'/storage/' + user.profile_photo" class="w-full h-full object-cover">
                            <span v-else>{{ (user.name || 'U').charAt(0).toUpperCase() }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-900 uppercase tracking-widest mb-1">Fotografía Pública</span>
                            <p class="text-xs font-medium text-slate-500">Archivos JPG, PNG o GIF. Máximo 2MB.</p>
                        </div>
                    </div>
                    <button @click="isEditingPhoto = true" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 text-xs font-bold uppercase tracking-widest transition-colors border-2 border-transparent">
                        Editar
                    </button>
                </div>

                <form v-else @submit.prevent="submitPhoto" class="bg-slate-50 p-6 border-2 border-slate-200">
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div class="w-32 h-32 bg-white border-2 border-slate-300 flex flex-col items-center justify-center overflow-hidden relative group shrink-0">
                            <img v-if="fotoPreview" :src="fotoPreview" class="w-full h-full object-cover">
                            <img v-else-if="user.profile_photo" :src="'/storage/' + user.profile_photo" class="w-full h-full object-cover">
                            <span v-else class="text-5xl font-black text-slate-300">{{ (user.name || 'U').charAt(0).toUpperCase() }}</span>
                            
                            <label class="absolute inset-0 bg-slate-900/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer text-xs font-bold uppercase tracking-widest text-white">
                                Cambiar
                                <input type="file" class="hidden" accept="image/*" @change="selectNewPhoto">
                            </label>
                        </div>
                        <div class="text-center sm:text-left">
                            <p class="text-sm font-bold text-slate-900 uppercase">Selecciona una nueva imagen</p>
                            <p class="text-xs text-slate-500 mt-1 font-medium">Haz clic en el recuadro para subir.</p>
                            <div v-if="photoForm.errors.profile_photo" class="text-red-500 text-xs mt-2 font-medium">{{ photoForm.errors.profile_photo }}</div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-4 mt-6">
                        <button type="button" @click="cancelPhotoEdit" class="text-xs font-bold text-slate-500 uppercase tracking-widest hover:text-slate-800 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="photoForm.processing" class="bg-[#E85D75] text-white border-2 border-[#E85D75] px-6 py-2 uppercase font-bold tracking-widest text-xs hover:bg-[#D94F6A] transition-all disabled:opacity-50">
                            {{ photoForm.processing ? 'Subiendo...' : 'Guardar Foto' }}
                        </button>
                    </div>
                </form>
            </div>
            <!-- ==========================================
                 3. NOMBRE Y APELLIDO (Summary-to-Edit)
                 ========================================== -->
            <div class="p-6 border-b-2 border-slate-100">
                <div v-if="!isEditingName" class="flex justify-between items-start">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 w-full pr-8">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nombre</span>
                            <span class="font-medium text-slate-900 text-lg">{{ user.name }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Apellido</span>
                            <span class="font-medium text-slate-900 text-lg">{{ user.last_name || 'No definido' }}</span>
                        </div>
                    </div>
                    
                    <button v-if="user.kyc_verified != 1 && user.kyc_verified !== true" @click="isEditingName = true" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 text-xs font-bold uppercase tracking-widest transition-colors border-2 border-transparent shrink-0">
                        Editar
                    </button>
                    <div v-else class="text-slate-400 flex items-center justify-center p-2 shrink-0" title="Nombre bloqueado por verificación KYC">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>

                <form v-else @submit.prevent="submitName" class="bg-slate-50 p-6 border-2 border-slate-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Nombre</label>
                            <input v-model="nameForm.name" type="text" class="w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-medium focus:border-[#E85D75] focus:ring-0 transition-colors" required>
                            <div v-if="nameForm.errors.name" class="text-red-500 text-xs mt-1 font-medium">{{ nameForm.errors.name }}</div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Apellido</label>
                            <input v-model="nameForm.last_name" type="text" class="w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-medium focus:border-[#E85D75] focus:ring-0 transition-colors">
                            <div v-if="nameForm.errors.last_name" class="text-red-500 text-xs mt-1 font-medium">{{ nameForm.errors.last_name }}</div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-4 mt-6">
                        <button type="button" @click="cancelNameEdit" class="text-xs font-bold text-slate-500 uppercase tracking-widest hover:text-slate-800 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="nameForm.processing" class="bg-[#E85D75] text-white border-2 border-[#E85D75] px-6 py-2 uppercase font-bold tracking-widest text-xs hover:bg-[#D94F6A] transition-all disabled:opacity-50">
                            {{ nameForm.processing ? 'Guardando...' : 'Guardar Nombres' }}
                        </button>
                    </div>
                </form>

                <p v-if="user.kyc_verified == 1 || user.kyc_verified === true" class="text-[11px] text-slate-400 mt-4 font-medium flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Tu nombre ha sido bloqueado por razones de seguridad tras completar la verificación KYC.
                </p>
            </div>
            <!-- ==========================================
                 4. CORREO ELECTRÓNICO (Solo lectura)
                 ========================================== -->
            <div class="p-6">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Correo Electrónico</label>
                <input :value="user.email" type="email" class="w-full bg-slate-100 border-2 border-slate-300 text-slate-500 px-4 py-3 font-medium cursor-not-allowed focus:ring-0" disabled>
                <p class="text-xs text-slate-500 mt-2 font-medium">El correo no puede modificarse por razones de seguridad (KYC).</p>
            </div>

        </div>
    </section>
</template>