<script setup>
import { computed, ref } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ListCard from '@/Components/Dashboards/ListCard.vue';
import SquadMembersList from '@/Components/Dashboards/SquadMembersList.vue';
import ProjectMilestone from '@/Components/Dashboards/ProjectMilestone.vue';
import ProUpgradeModal from '@/Components/ProUpgradeModal.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    activeProject: {
        type: Object,
        default: null,
    },
    availableProjects: {
        type: Array,
        default: () => [],
    },
});

const isUpgradeModalOpen = ref(false);
const showDetailedRequirements = ref(false);

const page = usePage();
const isUserPro = computed(() => page.props.auth?.user?.is_pro === true);

// Fallback para no romper la vista cuando el developer aún no tiene proyecto asignado.
const project = computed(() => props.activeProject ?? {
    id: null,
    name: 'SIN PROYECTO ACTIVO',
    squad_name: 'SIN ASIGNAR',
    client: 'SIN ASIGNAR',
    budget: 'A CONVENIR',
    description: 'AÚN NO TIENES UN PROYECTO ASIGNADO A TU ESCUADRÓN.',
    isClientPro: false,
    isSquadPro: isUserPro.value,
    detailedRequirements: null,
    progress: 0,
    milestones: [],
    team: [],
});

const handleRequirementsClick = () => {
    if (!project.value.isSquadPro) {
        isUpgradeModalOpen.value = true;
        return;
    }

    showDetailedRequirements.value = !showDetailedRequirements.value;
};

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
            <div class="flex flex-col items-end gap-1 w-full sm:w-80 lg:w-[24.5rem]">
                <label
                    for="dev-project-selector"
                    class="w-full text-[10px] font-black text-slate-500 uppercase tracking-widest"
                >
                    Proyecto ({{ availableProjects.length }}):
                </label>
                <select
                    id="dev-project-selector"
                    :value="project.id"
                    @change="selectProject"
                    class="w-full truncate bg-white border-2 border-slate-300 text-slate-900 text-xs font-bold uppercase pl-3 pr-8 py-2.5 focus:outline-none focus:ring-0 focus:border-[#E85D75] cursor-pointer shadow-sm"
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
        <!-- Columna principal: Descripción e Hitos -->
        <div class="lg:col-span-2 space-y-6">
            <ListCard title="Descripción" color="violet">
                <p class="text-sm text-slate-700 font-medium leading-relaxed whitespace-pre-line">
                    {{ project.description }}
                </p>

                <div
                    v-if="project.id || !project.isSquadPro"
                    class="mt-4 pt-4 border-t-2 border-slate-200 flex flex-wrap items-center justify-between gap-3"
                >
                    <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">
                        Requisitos Técnicos Detallados
                    </span>

                    <button
                        type="button"
                        @click="handleRequirementsClick"
                        class="px-3 py-1.5 text-xs font-black uppercase tracking-wider border-2 transition-colors cursor-pointer"
                        :class="project.isSquadPro
                            ? 'bg-slate-900 text-white border-slate-900 hover:bg-[#E85D75] hover:border-[#E85D75]'
                            : 'bg-rose-50 text-[#E85D75] border-[#E85D75] hover:bg-[#E85D75] hover:text-white'"
                    >
                        {{ project.isSquadPro
                            ? (showDetailedRequirements ? 'Ocultar Requisitos' : 'Ver Requisitos Técnicos')
                            : 'Desbloquear con Plan Pro'
                        }}
                    </button>
                </div>

                <div
                    v-if="project.id && project.isSquadPro && showDetailedRequirements"
                    class="mt-3 p-4 bg-slate-50 border-2 border-slate-200"
                >
                    <p
                        v-if="project.isClientPro && project.detailedRequirements"
                        class="text-sm text-slate-700 font-medium leading-relaxed whitespace-pre-line"
                    >
                        {{ project.detailedRequirements }}
                    </p>
                    <p v-else class="text-sm text-slate-500 font-medium">
                        El cliente aún no ha cargado requisitos técnicos detallados (o no cuenta con Plan Pro).
                    </p>
                </div>
            </ListCard>

            <ListCard title="Hitos del Proyecto" color="green">
                <ProjectMilestone
                    v-for="(milestone, idx) in project.milestones"
                    :key="milestone.id ?? idx"
                    :milestone="milestone"
                    :index="idx"
                />

                <div
                    v-if="project.milestones.length === 0"
                    class="p-10 text-center border-2 border-dashed border-slate-200 flex flex-col items-center justify-center gap-2"
                >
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

    <ProUpgradeModal
        :is-open="isUpgradeModalOpen"
        feature-name="Requisitos Técnicos Detallados"
        route-name="client.pricing"
        @close="isUpgradeModalOpen = false"
    />
</template>