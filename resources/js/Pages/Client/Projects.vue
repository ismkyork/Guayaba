<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';
import ProjectCard from '@/Components/Dashboards/ProjectCard.vue';

defineOptions({ layout: DashboardLayout });

const projects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', squad: 'SQUAD ALPHA', budget: '$12,500', progress: 65, nextMilestone: 'FRONTEND - SEMANA 2', dueDate: '2026-06-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', squad: 'SQUAD BETA', budget: '$8,200', progress: 40, nextMilestone: 'BACKEND API', dueDate: '2026-06-30', status: 'EN PROGRESO', priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', squad: 'SQUAD GAMMA', budget: '$15,000', progress: 20, nextMilestone: 'DISEÑO UI/UX', dueDate: '2026-07-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 4, name: 'PAYMENT GATEWAY', squad: 'SQUAD ZETA', budget: '$9,800', progress: 75, nextMilestone: 'INTEGRACION API', dueDate: '2026-06-10', status: 'EN PROGRESO', priority: 'CRITICA' }
]);
</script>

<template>
    <Head title="Proyectos | Cliente" />

    <SectionTitle 
        title="Detalle de Proyectos" 
        subtitle="Información detallada de tus proyectos"
    >
        <template #actions>
            <ActionButton 
                label="+ Nuevo Proyecto"
                color="rose"
                :route="'client.projects.create'"
            />
        </template>
    </SectionTitle>

    <!-- PROYECTOS ACTIVOS -->
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyectos Activos</h2>
        </div>
        <div class="p-4 space-y-4">
            <ProjectCard 
                v-for="project in projects" 
                :key="project.id"
                :project="project"
            />
            <div v-if="projects.length === 0" class="text-center py-8 text-slate-500 font-black uppercase tracking-wider">
                No tienes proyectos activos
            </div>
        </div>
    </div>
</template>