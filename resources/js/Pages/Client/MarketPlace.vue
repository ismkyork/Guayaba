<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import SquadCard from '@/Components/Dashboards/SquadCard.vue';

defineOptions({ layout: DashboardLayout });

// ¡Magia! Aquí recibimos la data real desde la base de datos a través de Laravel/Inertia
const props = defineProps({
    squads: {
        type: Array,
        required: true,
        default: () => []
    }
});
</script>

<template>
    <Head title="Marketplace | Cliente" />

    <SectionTitle 
        title="Marketplace de Squads" 
        subtitle="Encuentra el equipo perfecto para tu proyecto"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <SquadCard 
            v-for="squad in squads" 
            :key="squad.id"
            :squad="squad"
        />
    </div>

    <div v-if="squads.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-2 border-dashed border-slate-300 mt-8">
        No hay squads disponibles en este momento.
    </div>
</template>