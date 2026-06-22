<script setup>
import { ref } from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';

const user = usePage().props.auth.user;
const fotoPreview = ref(null); // Aquí enlazarás la foto de BD cuando esté disponible

const form = useForm({
    name: user.name || '',
    last_name: user.last_name || '',
    email: user.email || '',
    foto_perfil: null,
});

const selectNuevaFoto = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.foto_perfil = file;
        fotoPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'patch', // Falsifica el método a PATCH para que Laravel lo acepte
    })).post(route('profile.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900 border-b-2 border-slate-100 pb-4">Identidad</h2>
            <p class="mt-2 text-sm text-slate-500 font-medium">Actualiza cómo te ven las empresas y otros squads.</p>
        </header>

        <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-5 border-2 border-slate-200 bg-white shadow-sm">
            <div>
                <h3 class="font-bold text-slate-900 uppercase tracking-widest text-xs mb-1">Estado de Verificación (KYC)</h3>
                <p class="text-sm text-slate-500 font-medium">Requerido para operar de forma segura en el marketplace.</p>
            </div>
            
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
                    
                    <label class="absolute inset-0 bg-slate-900/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer text-xs font-bold uppercase tracking-widest text-white">
                        Cambiar
                        <input type="file" class="hidden" accept="image/*" @change="selectNuevaFoto">
                    </label>
                </div>
                <div class="text-center sm:text-left">
                    <p class="text-sm font-bold text-slate-900 uppercase">Fotografía Pública</p>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Archivos JPG, PNG o GIF. Máximo 2MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Nombre</label>
                    <input v-model="form.name" type="text" class="w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-medium focus:border-[#E85D75] focus:ring-0 transition-colors" required>
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.name }}</div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Apellido</label>
                    <input v-model="form.last_name" type="text" class="w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-medium focus:border-[#E85D75] focus:ring-0 transition-colors">
                    <div v-if="form.errors.last_name" class="text-red-500 text-xs mt-1 font-medium">{{ form.errors.last_name }}</div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Correo Electrónico</label>
                <input v-model="form.email" type="email" class="w-full bg-slate-100 border-2 border-slate-300 text-slate-500 px-4 py-3 font-medium cursor-not-allowed focus:ring-0" disabled>
                <p class="text-xs text-slate-500 mt-2 font-medium">El correo no puede modificarse por razones de seguridad (KYC).</p>
            </div>

            <div class="pt-6 border-t-2 border-slate-100 flex justify-end items-center gap-4">
                <transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0" leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                    <p v-if="form.recentlySuccessful" class="text-sm font-bold text-[#2D6A4F]">Guardado ✓</p>
                </transition>
                
                <button type="submit" :disabled="form.processing" 
                    class="bg-[#E85D75] text-white border-2 border-[#E85D75] px-8 py-3 uppercase font-bold tracking-widest text-sm hover:bg-[#D94F6A] transition-all disabled:opacity-50 shadow-md shadow-[#E85D75]/20">
                    {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
                </button>
            </div>
        </form>
    </section>
</template>