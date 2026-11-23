<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const props = defineProps({
    squad: { type: Object, required: true },
    projects: { type: Array, default: () => []}
});

const page = usePage();

// Capturamos los proyectos activos del cliente logueado
const clientProjects = computed(() => {
    if (props.projects && props.projects.length > 0) {
        return props.projects;
    }
    return page.props.clientProjects || page.props.projects || page.props.myProjects || [];
});

const inviteSent = ref(false); 
const isHiring = ref(false);
const isSelectingProject = ref(false);
const localWarning = ref('');
const selectedProjectId = ref(clientProjects.value[0]?.id || null);

const initiateHire = () => {
    localWarning.value = '';
    
    if (clientProjects.value.length === 0) {
        localWarning.value = 'Primero debes publicar un Proyecto en tu Panel para poder invitar a un Squad.';
        return;
    }

    if (clientProjects.value.length === 1) {
        dispatchInvite(clientProjects.value[0].id);
        return;
    }

    // Si tiene varios proyectos, abrimos el mini-selector
    selectedProjectId.value = clientProjects.value[0].id;
    isSelectingProject.value = true;
};

const confirmMultiProjectHire = () => {
    if (!selectedProjectId.value) return;
    dispatchInvite(selectedProjectId.value);
};

// Disparo al backend: apunta a ProjectMatchController@inviteSquad
const dispatchInvite = (projectId) => {
    isHiring.value = true;
    localWarning.value = '';

    const routeName = typeof route().has === 'function' && route().has('matches.invite') 
        ? 'matches.invite' 
        : 'projects.invite-squad';

    router.post(route(routeName, projectId), {
        squad_id: props.squad.id
    }, {
        preserveScroll: true,
        onSuccess: (page) => {
            isHiring.value = false;
            isSelectingProject.value = false;

            //  Verificamos si Laravel devolvió un mensaje de error en la sesión
           const flashError = page.props.flash?.error || page.props.error;
            if (!flashError) {
                inviteSent.value = true;
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
            
        },
        onError: (errors) => {
            isHiring.value = false;
            isSelectingProject.value = false;
            console.error(errors);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
};

const getStars = (rating) => {
    const fullStars = Math.floor(rating);
    const hasHalf = rating - fullStars >= 0.5;
    return '★'.repeat(fullStars) + (hasHalf ? '½' : '') + '☆'.repeat(5 - fullStars - (hasHalf ? 1 : 0));
};
</script>

<template>
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-500 flex flex-col overflow-hidden">
        <!-- Cabecera -->
        <div class="bg-gradient-to-r from-rose-50/50 to-slate-50/50 p-4 border-b-2 border-slate-300">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ squad.name }}</h2>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Líder: {{ squad.leader }}</p>
                </div>
                <div class="text-right">
                    <div class="text-amber-500 text-sm font-bold">{{ getStars(squad.reputation) }}</div>
                    <span class="text-slate-400 text-xs font-bold">({{ squad.reputation }})</span>
                </div>
            </div>
        </div>

        <!-- Contenido -->
        <div class="p-4 flex-1 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Especialidad</span>
                <span class="text-[#2D6A4F] font-black uppercase tracking-wider">{{ squad.specialty }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Miembros</span>
                <span class="text-slate-900 font-bold">{{ squad.members }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs font-black uppercase tracking-wider">Proyectos Completados</span>
                <span class="text-slate-900 font-bold">{{ squad.projectsCompleted }}</span>
            </div>
            <p class="text-slate-600 text-sm leading-relaxed border-t-2 border-slate-200 pt-3 mt-1">
                {{ squad.description }}
            </p>
        </div>

        <!-- Botón / Selector de proyecto -->
        <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50 space-y-3">
            <p v-if="localWarning" class="text-xs font-bold text-rose-600 text-center">
                {{ localWarning }}
            </p>
            <!-- Selector de proyecto cuando hay múltiples -->
            <div v-if="isSelectingProject" class="space-y-2 animate-in fade-in duration-200">
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-500">¿Para cuál proyecto?</label>
                <div class="flex gap-2">
                    <select v-model="selectedProjectId" class="guayaba-select !py-1.5 text-xs flex-1">
                        <option v-for="p in clientProjects" :key="p.id" :value="p.id">{{ p.title }}</option>
                    </select>
                    <button @click="confirmMultiProjectHire" class="px-3 bg-[#2D6A4F] text-white font-bold text-xs uppercase tracking-wider border-2 border-[#2D6A4F] hover:bg-[#1B4332] transition-colors">
                        OK
                    </button>
                </div>
            </div>
       

            <!-- Botón principal de contratar -->
            <button 
                v-else
                @click="initiateHire"
                :disabled="isHiring || inviteSent"
                :class="inviteSent ? '!bg-emerald-600 !border-emerald-600' : 'bg-[#E85D75] border-[#E85D75]'"
                class="w-full py-2.5 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 text-sm uppercase tracking-wider shadow-lg shadow-[#E85D75]/25 hover:shadow-[#E85D75]/40 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <span v-if="isHiring">Conectando...</span>
                <span v-else-if="inviteSent">✓ Invitación Enviada</span>
                <span v-else>Contratar Squad →</span>
            </button>
        </div>
    </div>
</template>