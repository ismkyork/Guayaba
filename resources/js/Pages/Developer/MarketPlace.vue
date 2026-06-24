<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ClientProjectCard from '@/Components/Dashboards/ClientProjectCard.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    projects: {
        type: Array,
        required: true,
        default: () => []
    }
});
</script>

<template>
    <Head title="Marketplace | Developer" />

    <SectionTitle 
        title="Marketplace de Proyectos" 
        subtitle="Encuentra proyectos abiertos y postula a tu squad"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <ClientProjectCard 
            v-for="project in projects" 
            :key="project.id"
            :project="project"
        />
    </div>

    <div v-if="projects.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-2 border-dashed border-slate-300 mt-8">
        No hay proyectos disponibles en este momento.
    </div>
</template>