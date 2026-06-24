<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const props = defineProps({
    squad: { type: Object, required: true }
});

const page = usePage();

// Capturamos los proyectos activos del cliente logueado (tu backend debe compartirlos)
const clientProjects = computed(() => page.props.auth.user.client_projects || []);

const isHiring = ref(false);
const isSelectingProject = ref(false);
const selectedProjectId = ref(clientProjects.value[0]?.id || null);

const initiateHire = () => {
    if (clientProjects.value.length === 0) {
        alert('Primero debes publicar un Proyecto en tu Panel para poder invitar a un Squad.');
        return;
    }

    if (clientProjects.value.length === 1) {
        dispatchInvite(clientProjects.value[0].id);
        return;
    }

    // Si tiene varios proyectos, abrimos el mini-selector abajo
    isSelectingProject.value = true;
};

const confirmMultiProjectHire = () => {
    if (!selectedProjectId.value) return;
    dispatchInvite(selectedProjectId.value);
};

// =========================================================
// DISPARO AL BACKEND: Apunta a ProjectMatchController@inviteSquad
// =========================================================
const dispatchInvite = (projectId) => {
    isHiring.value = true;

    // Fíjate en la firma de tu controlador: URL = proyecto, Body = squad_id
    router.post(route('projects.invite-squad', projectId), {
        squad_id: props.squad.id
    }, {
        preserveScroll: true,
        onSuccess: () => {
            isHiring.value = false;
            isSelectingProject.value = false;
        },
        onError: () => { isHiring.value = false; }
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
        
        <div class="p-4 border-t-2 border-slate-300 bg-slate-50/50 space-y-3">
            
            <div v-if="isSelectingProject" class="space-y-2 animate-in fade-in duration-200">
                <label class="block text-[10px] font-black uppercase tracking-wider text-slate-500">¿Para cuál proyecto?</label>
                <div class="flex gap-2">
                    <select v-model="selectedProjectId" class="guayaba-select !py-1.5 text-xs flex-1">
                        <option v-for="p in clientProjects" :key="p.id" :value="p.id">{{ p.title }}</option>
                    </select>
                    <button @click="confirmMultiProjectHire" class="px-3 bg-[#2D6A4F] text-white font-bold text-xs uppercase tracking-wider border-2 border-[#2D6A4F]">OK</button>
                </div>
            </div>

            <button 
                v-else
                @click="initiateHire"
                :disabled="isHiring"
                class="w-full py-2.5 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 text-sm uppercase tracking-wider shadow-lg shadow-[#E85D75]/25 hover:shadow-[#E85D75]/40 disabled:opacity-50 cursor-pointer"
            >
                {{ isHiring ? 'Conectando...' : 'Contratar Squad →' }}
            </button>

        </div>
    </div>
</template>