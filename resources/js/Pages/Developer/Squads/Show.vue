<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3'; 
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    squad: Object,
    members: Array,
    pendingInvitations: Array,
    logo_url: String,
    portfolio: { type: Array, default: () => [] } // Cascarón listo para el portafolio
});

const page = usePage();
const currentUser = page.props.auth.user;

// ==========================================
// 1. AVATAR STACK (Líder + Miembros)
// ==========================================
const allSquadUsers = computed(() => {
    const leader = { ...currentUser, is_leader: true };
    return [leader, ...props.members];
});

// ==========================================
// 2. LOGO UPLOAD TRIGGER
// ==========================================
const logoFileInput = ref(null);
const triggerLogoSelect = () => logoFileInput.value.click();

const handleLogoUpload = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const logoForm = useForm({ logo: file });
    logoForm.post(route('squads.logo.update', props.squad.id), {
        preserveScroll: true,
        onSuccess: () => console.log("Logo despachado al Storage"),
    });
};

// ==========================================
// 3. INLINE EDITOR ("Sobre el Squad")
// ==========================================
const isEditingAbout = ref(false);
const aboutForm = useForm({
    description: props.squad.description || '',
});

const saveAboutSection = () => {
    aboutForm.put(route('squads.update', props.squad.id), {
        preserveScroll: true,
        onSuccess: () => { isEditingAbout.value = false; }
    });
};

// Control de Modales
const isInviteModalOpen = ref(false);
const inviteForm = useForm({ squad_id: props.squad.id, email: '' });

const sendInvitation = () => {
    inviteForm.post(route('squads.join'), {
        preserveScroll: true,
        onSuccess: () => {
            inviteForm.reset('email');
            isInviteModalOpen.value = false;
        },
    });
};

const removeMember = (userId) => {
    if (confirm('¿Estás seguro de expulsar a este programador del escuadrón?')) {
        router.delete(route('squads.members.destroy', { squad: props.squad.id, user: userId }));
    }
};
</script>

<template>
    <Head :title="'Squad: ' + squad.squad_name" />

    <div class="mb-6 border-l-4 border-[#2D6A4F] pl-4 flex justify-between items-end">
        <div>
            <Link :href="route('squads.index')" class="inline-flex items-center text-slate-400 hover:text-[#2D6A4F] font-bold text-xs uppercase tracking-widest transition-colors mb-2">
                &larr; VOLVER A MIS SQUADS
            </Link>
            <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">ADMINISTRAR SQUAD</h1>
        </div>

        <div class="hidden sm:flex items-center gap-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Equipo:</span>
            <div class="flex -space-x-2 overflow-hidden py-1">
                <div 
                    v-for="u in allSquadUsers" :key="u.id"
                    class="inline-flex h-8 w-8 rounded-full ring-2 ring-white text-white font-black text-xs items-center justify-center cursor-pointer transition-transform hover:scale-110 hover:z-10 shadow-sm"
                    :class="u.is_leader ? 'bg-[#E85D75]' : 'bg-[#2D6A4F]'"
                    :title="u.name + (u.is_leader ? ' (Líder)' : '')"
                >
                    {{ u.name.charAt(0) }}
                </div>
            </div>
        </div>
    </div>

    <div class="w-full bg-[#FAF8F6] p-6 lg:p-8 border-2 border-slate-200 shadow-sm rounded-lg relative">
        
        <div class="flex items-center gap-6 mb-10 pb-8 border-b-2 border-slate-200">
            
            <div 
                @click="triggerLogoSelect"
                class="w-24 h-24 sm:w-32 sm:h-32 bg-white border-2 border-slate-200 rounded-2xl flex items-center justify-center overflow-hidden shadow-sm flex-shrink-0 cursor-pointer group relative"
                title="Haz clic para subir un nuevo logo"
            >
                <img v-if="logo_url" :src="logo_url" alt="Logo" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                <span v-else class="text-4xl font-black text-[#E85D75] group-hover:scale-110 transition-transform">{{ squad.squad_name.charAt(0) }}</span>
                
                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <span class="text-white font-bold text-[10px] tracking-widest uppercase px-2 text-center">Cambiar Logo</span>
                </div>

                <input ref="logoFileInput" type="file" accept="image/*" class="hidden" @change="handleLogoUpload">
            </div>
            
            <div class="flex-1">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ squad.squad_name }}</h2>
                        <p class="text-slate-500 font-medium text-sm mt-1">Especialistas en {{ squad.specialty }} • Creado en {{ new Date(squad.created_at).getFullYear() }}</p>
                    </div>
                    <button @click="triggerLogoSelect" class="bg-white border-2 border-slate-200 text-slate-700 hover:border-[#E85D75] hover:text-[#E85D75] font-bold text-xs uppercase tracking-widest px-4 py-2 rounded-lg transition-colors whitespace-nowrap cursor-pointer">
                        Subir Imagen
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-8 space-y-8">
                
                <div class="bg-white border-2 border-slate-200 rounded-xl p-6 sm:p-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">SOBRE EL SQUAD</h3>
                        
                        <button 
                            @click="isEditingAbout = !isEditingAbout"
                            class="text-xs font-bold uppercase tracking-widest transition-colors flex items-center gap-1 cursor-pointer border-none bg-transparent"
                            :class="isEditingAbout ? 'text-amber-600 hover:text-amber-700' : 'text-slate-400 hover:text-[#2D6A4F]'"
                        >
                            {{ isEditingAbout ? '✕ Cancelar' : '✏️ Editar' }}
                        </button>
                    </div>

                    <div v-if="!isEditingAbout" class="mb-6">
                        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-wrap font-medium">
                            {{ squad.description || `Somos un equipo enfocado en ${squad.specialty}. Aún no hemos redactado nuestra biografía.` }}
                        </p>
                    </div>

                    <form v-else @submit.prevent="saveAboutSection" class="space-y-3 mb-6">
                        <textarea 
                            v-model="aboutForm.description"
                            rows="4" 
                            placeholder="Redacta la biografía de tu escuadrón, sus hitos y qué tipo de clientes buscan..."
                            class="w-full p-3 bg-slate-50 border-2 border-slate-300 rounded-lg text-sm text-slate-800 font-medium focus:outline-none focus:border-[#2D6A4F]"
                        ></textarea>
                        <div class="flex justify-end">
                            <button type="submit" :disabled="aboutForm.processing" class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white text-xs font-bold uppercase tracking-widest rounded-lg transition-all cursor-pointer border-none">
                                {{ aboutForm.processing ? 'Guardando...' : 'Guardar texto' }}
                            </button>
                        </div>
                    </form>
                    
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-widest mb-3">STACK PRINCIPAL</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-rose-50 text-[#E85D75] px-3 py-1 text-xs font-bold rounded-md border border-rose-100">Vue.js</span>
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 text-xs font-bold rounded-md border border-slate-200">Laravel</span>
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 text-xs font-bold rounded-md border border-slate-200">Tailwind CSS</span>
                    </div>
                </div>

                <div class="bg-white border-2 border-slate-200 rounded-xl p-6 sm:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">PORTAFOLIO</h3>
                            <p class="text-xs text-slate-500 font-medium">Proyectos terminados y enlaces en vivo</p>
                        </div>
                        <button @click="alert('Módulo de creación de portafolio en construcción')" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-widest px-3 py-2 rounded-lg transition-colors flex items-center gap-1 cursor-pointer border-none">
                            <span>+</span> PROYECTO
                        </button>
                    </div>

                    <div v-if="portfolio.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        </div>
                    
                    <div v-else class="p-8 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-lg">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sin proyectos cargados</p>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Sube capturas de tus mejores desarrollos para ganar reputación.</p>
                    </div>
                </div>

                <div class="bg-white border-2 border-slate-200 rounded-xl p-6 sm:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">MIEMBROS ({{ members.length + 1 }})</h3>
                        <button 
                            @click="isInviteModalOpen = true"
                            class="bg-[#E85D75] hover:bg-[#D94F6A] text-white font-bold text-xs uppercase tracking-widest px-4 py-2 rounded-lg transition-colors flex items-center gap-2 shadow-sm cursor-pointer border-none"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                            INVITAR
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-4 p-4 border-2 border-[#E85D75]/20 bg-rose-50/50 rounded-lg">
                            <div class="w-12 h-12 rounded-full bg-[#E85D75] text-white flex items-center justify-center font-black text-lg">
                                {{ currentUser.name.charAt(0) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ currentUser.name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ currentUser.email }}</p>
                            </div>
                            <span class="bg-white text-[#E85D75] text-[10px] font-black px-2 py-1 rounded border border-[#E85D75]/30 uppercase tracking-widest">
                                LÍDER
                            </span>
                        </div>

                        <div v-for="member in members" :key="member.email" class="flex items-center gap-4 p-4 border-2 border-slate-100 hover:border-slate-200 bg-white rounded-lg transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-[#2D6A4F] text-white flex items-center justify-center font-black text-lg">
                                {{ member.name.charAt(0) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ member.name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ member.email }}</p>
                            </div>
                            <button 
                                @click="removeMember(member.id)" 
                                title="Expulsar miembro"
                                class="p-2 text-slate-300 hover:text-[#E85D75] hover:bg-rose-50 rounded-md transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 cursor-pointer border-none bg-transparent"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-4 space-y-6">
                
                <div class="bg-white border-2 border-slate-200 rounded-xl p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">ESTADÍSTICAS DEL EQUIPO</h3>
                    <div class="space-y-4 font-medium text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 flex items-center gap-2"><span class="text-[#2D6A4F]">✓</span> Proyectos Exitosos</span>
                            <span class="text-slate-900 font-bold">0</span>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-100 pt-4">
                            <span class="text-slate-600 flex items-center gap-2"><span class="text-yellow-400">★</span> Calificación</span>
                            <span class="text-slate-900 font-bold">N/A</span>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-100 pt-4">
                            <span class="text-slate-600 flex items-center gap-2"><span class="text-[#E85D75]">⏱</span> Disponibilidad</span>
                            <span class="text-[#2D6A4F] font-bold">Inmediata</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border-2 border-slate-200 rounded-xl p-6 shadow-sm">
                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">INVITACIONES PENDIENTES</h4>
                    <ul v-if="pendingInvitations.length > 0" class="space-y-3">
                        <li v-for="invitation in pendingInvitations" :key="invitation.email" class="flex justify-between items-center border-b border-slate-100 pb-2 last:border-0 last:pb-0">
                            <span class="text-sm font-medium text-slate-700 truncate pr-2">{{ invitation.email }}</span>
                            <span class="text-yellow-600 text-[10px] font-bold uppercase tracking-widest bg-yellow-50 px-2 py-1 rounded">Enviada</span>
                        </li>
                    </ul>
                    <div v-else class="text-center p-4 border-2 border-dashed border-slate-100 rounded-lg">
                        <p class="text-xs text-slate-500 font-medium">No hay invitaciones en espera.</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div v-if="isInviteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white border-2 border-slate-200 w-full max-w-md shadow-2xl rounded-xl overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <div class="border-b-2 border-slate-100 p-5 bg-slate-50 flex justify-between items-center">
                <h3 class="text-slate-900 font-black text-lg uppercase tracking-tight">AÑADIR AL EQUIPO</h3>
                <button @click="isInviteModalOpen = false" class="text-slate-400 hover:text-[#E85D75] transition-colors rounded-full p-1 hover:bg-rose-50 cursor-pointer border-none bg-transparent">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <div class="p-6">
                <p class="text-slate-500 text-sm font-medium mb-6 leading-relaxed">
                    Ingresa el correo electrónico del desarrollador. Recibirá un enlace mágico para unirse a tu squad automáticamente.
                </p>
                <form @submit.prevent="sendInvitation" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">CORREO ELECTRÓNICO</label>
                        <input 
                            v-model="inviteForm.email" type="email" placeholder="dev@ejemplo.com"
                            class="w-full bg-white border-2 border-slate-300 text-slate-800 px-4 py-3 font-medium text-sm focus:border-[#E85D75] focus:outline-none transition-colors rounded-lg placeholder:text-slate-400"
                            required
                        >
                        <p v-if="inviteForm.errors.email" class="text-[#E85D75] font-bold text-xs mt-2">{{ inviteForm.errors.email }}</p>
                    </div>
                    <div class="pt-4 flex gap-3">
                        <button type="button" @click="isInviteModalOpen = false" class="flex-1 px-4 py-3 bg-white border-2 border-slate-200 text-slate-600 font-bold uppercase tracking-widest text-xs hover:bg-slate-50 transition-colors rounded-lg cursor-pointer">
                            CANCELAR
                        </button>
                        <button type="submit" :disabled="inviteForm.processing" class="flex-1 px-4 py-3 bg-[#E85D75] text-white border-2 border-[#E85D75] font-bold uppercase tracking-widest text-xs hover:bg-[#D94F6A] transition-colors rounded-lg disabled:opacity-50 cursor-pointer">
                            {{ inviteForm.processing ? 'ENVIANDO...' : 'INVITAR' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-in { animation: animate-in 0.2s ease-out; }
@keyframes animate-in {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
</style>
