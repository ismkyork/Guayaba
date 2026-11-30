<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';
import ProjectCard from '@/Components/Dashboards/ProjectCard.vue';

defineOptions({ layout: DashboardLayout });

defineProps({
    activeProjects: {
        type: Array,
        default: () => []
    },
    completedProjects: {
        type: Array,
        default: () => []
    }
});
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
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500 mb-8">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyectos Activos</h2>
        </div>
        <div class="p-4 space-y-4">
            <ProjectCard 
                v-for="project in activeProjects" 
                :key="project.id"
                :project="project"
            />
            <div v-if="activeProjects.length === 0" class="text-center py-8 text-slate-500 font-black uppercase tracking-wider">
                No tienes proyectos activos
            </div>
        </div>
    </div>

    <!-- PROYECTOS COMPLETADOS -->
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(45,106,79,0.15)] transition-all duration-500">
        <div class="bg-[#2D6A4F] border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyectos Completados</h2>
        </div>
        <div class="p-4 space-y-4">
            <ProjectCard 
                v-for="project in completedProjects" 
                :key="project.id"
                :project="project"
            />
            <div v-if="completedProjects.length === 0" class="text-center py-8 text-slate-500 font-black uppercase tracking-wider">
                Aún no tienes proyectos completados
            </div>
        </div>
    </div>
</template>