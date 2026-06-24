<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';
import SquadManagementCard from '@/Components/Dashboards/SquadManagementCard.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    managedSquads: Array,
    memberSquads: Array
});
</script>

<template>
    <Head title="Mis Squads | Developer" />

    <SectionTitle 
        title="Mis Squads" 
        subtitle="Gestiona o revisa tus equipos de desarrollo"
    >
        <template #actions>
            <ActionButton 
                v-if="managedSquads.length === 0"
                label="+ Nuevo Squad"
                color="violet"
                :route="'squads.create'"
            />
            <div 
                v-else
                title="Ya eres líder de un equipo. No puedes crear otro."
                class="px-4 py-2 bg-slate-200 text-slate-500 font-black border-2 border-slate-300 cursor-not-allowed text-sm flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Límite Alcanzado
            </div>
        </template>
    </SectionTitle>

    <!-- Squads Liderados -->
    <div class="mb-12">
        <div v-if="managedSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <SquadManagementCard 
                v-for="squad in managedSquads" 
                :key="squad.id"
                :squad="squad"
                type="leader"
            />
        </div>

        <div v-else class="text-center py-8">
            <p class="text-slate-500 font-bold uppercase tracking-wider">Aún no lideras ningún equipo.</p>
        </div>
    </div>

    <!-- Squads Asociados -->
    <div>
        <h2 class="text-xl font-black text-slate-900 tracking-tight mb-6">Squads Asociados</h2>

        <div v-if="memberSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <SquadManagementCard 
                v-for="squad in memberSquads" 
                :key="squad.id"
                :squad="squad"
                type="member"
            />
        </div>

        <div v-else class="text-center py-8">
            <p class="text-slate-500 font-bold uppercase tracking-wider">No perteneces a ningún equipo por el momento.</p>
        </div>
    </div>
</template>