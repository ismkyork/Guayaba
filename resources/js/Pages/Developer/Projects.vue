<script setup>
import { computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ListCard from '@/Components/Dashboards/ListCard.vue';
import SquadMembersList from '@/Components/Dashboards/SquadMembersList.vue';
import ProjectMilestone from '@/Components/Dashboards/ProjectMilestone.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    activeProject: {
        type: Object,
        default: null
    },
    availableProjects: {
        type: Array,
        default: () => [],
    },
});

// Fallback para no romper la vista cuando el developer aún no tiene proyecto asignado.
const project = computed(() => props.activeProject ?? {
    id: null,
    name: 'SIN PROYECTO ACTIVO',
    squad_name: 'SIN ASIGNAR',
    client: 'SIN ASIGNAR',
    budget: 'A CONVENIR',
    description: 'AÚN NO TIENES UN PROYECTO ASIGNADO A TU ESCUADRÓN.',
    progress: 0,
    milestones: [],
    team: [],
});

const completedMilestones = computed(
    () => project.value.milestones.filter(m => m.completed).length
);

// Cambia el proyecto mostrado recargando únicamente los datos necesarios vía Inertia
const selectProject = (event) => {
    const projectId = event.target.value;
    if (!projectId) return;

    router.get(route('dev.projects'), { project: projectId }, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Proyectos | Developer" />

    <SectionTitle
        :title="'Detalle del Proyecto'"
        :subtitle="`${project.name} - ${project.client}`"
    >
        <template #actions v-if="availableProjects.length > 0">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <label
                    for="dev-project-selector"
                    class="text-[10px] font-black text-slate-500 uppercase tracking-widest whitespace-nowrap"
                >
                    Proyecto ({{ availableProjects.length }}):
                </label>
                <select
                    id="dev-project-selector"
                    :value="project.id"
                    @change="selectProject"
                    class="bg-white border-2 border-slate-300 text-slate-900 text-xs font-bold uppercase px-3 py-2 focus:outline-none focus:border-[#E85D75] min-w-[240px] max-w-xs cursor-pointer shadow-sm"
                >
                    <option
                        v-for="item in availableProjects"
                        :key="item.id"
                        :value="item.id"
                    >
                        {{ item.name }} ({{ item.squad_name }})
                    </option>
                </select>
            </div>
        </template>
    </SectionTitle>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Hitos del Proyecto -->
        <div class="lg:col-span-2">
            <ListCard title="Hitos del Proyecto" color="green">
                <ProjectMilestone
                    v-for="(milestone, idx) in project.milestones"
                    :key="milestone.id ?? idx"
                    :milestone="milestone"
                    :index="idx"
                />

                <div v-if="project.milestones.length === 0"
                     class="p-10 text-center border-2 border-dashed border-slate-200 flex flex-col items-center justify-center gap-2">
                    <p class="text-lg font-black text-slate-700 uppercase tracking-wider">Sin hitos registrados</p>
                    <p class="text-sm text-slate-500 font-medium">El cliente aún no ha definido los hitos de este proyecto.</p>
                </div>
            </ListCard>
        </div>

        <!-- Sidebar: Equipo y Resumen -->
        <div class="space-y-6">
            <SquadMembersList
                :members="project.team"
                :show-actions="false"
            />

            <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
                <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                    <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Resumen</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Progreso Total</span>
                        <span class="text-sm font-bold text-slate-900">{{ project.progress }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200">
                        <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: project.progress + '%' }"></div>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t-2 border-slate-200">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Hitos Completados</span>
                        <span class="text-sm font-bold text-slate-900">{{ completedMilestones }}/{{ project.milestones.length }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Squad</span>
                        <span class="text-sm font-bold text-slate-900">{{ project.squad_name }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Cliente</span>
                        <span class="text-sm font-bold text-slate-900">{{ project.client }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Presupuesto</span>
                        <span class="text-sm font-bold text-slate-900">{{ project.budget }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>