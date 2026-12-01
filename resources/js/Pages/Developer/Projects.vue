<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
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
const submittingMilestoneId = ref(null);

const page = usePage();
const authUser = computed(() => page.props.auth?.user ?? null);
const isUserPro = computed(() => authUser.value?.is_pro === true);
const isClientView = computed(() => page.url.startsWith('/client/'));
const flashSuccess = computed(() => page.props.flash?.success ?? null);
const flashError = computed(() => page.props.flash?.error ?? null);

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

const createMilestoneForm = useForm({
    title: '',
    amount: '',
});

const submitMilestoneForm = useForm({
    delivery_notes: '',
    delivery_url: '',
});

const createMilestone = () => {
    if (!project.value.id) return;

    createMilestoneForm.post(route('projects.milestones.store', project.value.id), {
        preserveScroll: true,
        onSuccess: () => createMilestoneForm.reset(),
    });
};

const openSubmitBox = (milestoneId) => {
    submittingMilestoneId.value = submittingMilestoneId.value === milestoneId ? null : milestoneId;
    submitMilestoneForm.reset();
    submitMilestoneForm.clearErrors();
};

const sendMilestoneDelivery = (milestoneId) => {
    submitMilestoneForm.post(route('milestones.submit', milestoneId), {
        preserveScroll: true,
        onSuccess: () => {
            submittingMilestoneId.value = null;
            submitMilestoneForm.reset();
        },
    });
};

const approveMilestone = (milestoneId) => {
    router.post(route('milestones.approve', milestoneId), {}, {
        preserveScroll: true,
    });
};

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
    <Head :title="isClientView ? 'Proyecto | Cliente' : 'Proyectos | Developer'" />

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

    <div v-if="flashSuccess" class="mb-6 p-4 bg-emerald-50 border-2 border-[#2D6A4F] text-[#2D6A4F] text-xs font-black uppercase tracking-wider">
        {{ flashSuccess }}
    </div>

    <div v-if="flashError" class="mb-6 p-4 bg-rose-50 border-2 border-[#E85D75] text-[#E85D75] text-xs font-black uppercase tracking-wider">
        {{ flashError }}
    </div>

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
                <!-- Formulario rápido para que el Cliente agregue hitos / objetivos -->
                <form
                    v-if="isClientView && project.id"
                    @submit.prevent="createMilestone"
                    class="mb-5 p-4 bg-slate-50 border-2 border-slate-300 space-y-3"
                >
                    <p class="text-[11px] font-black text-slate-700 uppercase tracking-widest">
                        + Agregar Objetivo / Hito al Proyecto
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input
                            v-model="createMilestoneForm.title"
                            type="text"
                            required
                            placeholder="Ej: Módulo de Nómina v1"
                            class="sm:col-span-2 bg-white border-2 border-slate-300 px-3 py-2 text-xs font-bold text-slate-900 focus:outline-none focus:border-[#2D6A4F]"
                        />
                        <input
                            v-model="createMilestoneForm.amount"
                            type="number"
                            step="0.01"
                            min="1"
                            required
                            placeholder="Monto USD (Ej: 500)"
                            class="bg-white border-2 border-slate-300 px-3 py-2 text-xs font-bold text-slate-900 focus:outline-none focus:border-[#2D6A4F]"
                        />
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span v-if="createMilestoneForm.errors.title || createMilestoneForm.errors.amount" class="text-xs font-bold text-[#E85D75]">
                            {{ createMilestoneForm.errors.title || createMilestoneForm.errors.amount }}
                        </span>
                        <button
                            type="submit"
                            :disabled="createMilestoneForm.processing"
                            class="ml-auto px-4 py-2 bg-slate-900 text-white text-xs font-black uppercase tracking-wider hover:bg-[#2D6A4F] transition-colors cursor-pointer disabled:opacity-50"
                        >
                            {{ createMilestoneForm.processing ? 'Guardando...' : 'Crear Hito' }}
                        </button>
                    </div>
                </form>

                <div class="space-y-4">
                    <div
                        v-for="(milestone, idx) in project.milestones"
                        :key="milestone.id ?? idx"
                        class="space-y-2"
                    >
                        <ProjectMilestone
                            :milestone="milestone"
                            :index="idx"
                        />

                        <!-- Barra de acciones según rol y estado del hito -->
                        <div class="flex flex-wrap items-center justify-end gap-2 px-1">
                            <!-- DEVELOPER (Líder): Entregar hito fondeado -->
                            <button
                                v-if="!isClientView && milestone.status === 'funded'"
                                type="button"
                                @click="openSubmitBox(milestone.id)"
                                class="px-3 py-1.5 bg-[#2D6A4F] text-white text-xs font-black uppercase tracking-wider hover:bg-slate-900 transition-colors cursor-pointer"
                            >
                                {{ submittingMilestoneId === milestone.id ? 'Cancelar' : 'Entregar Avance / Solicitar Revisión' }}
                            </button>

                            <!-- CLIENTE: Pagar hito si está locked/pending -->
                            <a
                                v-if="isClientView && ['locked', 'pending'].includes(milestone.status)"
                                :href="route('milestones.checkout', milestone.id)"
                                class="px-3 py-1.5 bg-amber-500 text-slate-950 text-xs font-black uppercase tracking-wider hover:bg-amber-400 transition-colors"
                            >
                                Financiar Hito (Escrow)
                            </a>

                            <!-- CLIENTE: Aprobar y liberar fondos si está en revisión o fondeado -->
                            <button
                                v-if="isClientView && ['in_review', 'funded'].includes(milestone.status)"
                                type="button"
                                @click="approveMilestone(milestone.id)"
                                class="px-3 py-1.5 bg-[#2D6A4F] text-white text-xs font-black uppercase tracking-wider hover:bg-slate-900 transition-colors cursor-pointer"
                            >
                                Aprobar y Liberar Fondos
                            </button>
                        </div>

                        <!-- Caja desplegable de entrega para el Developer -->
                        <form
                            v-if="!isClientView && submittingMilestoneId === milestone.id"
                            @submit.prevent="sendMilestoneDelivery(milestone.id)"
                            class="p-4 bg-emerald-50/60 border-2 border-[#2D6A4F] space-y-3"
                        >
                            <p class="text-[11px] font-black text-[#2D6A4F] uppercase tracking-widest">
                                Reportar Entrega del Hito
                            </p>
                            <textarea
                                v-model="submitMilestoneForm.delivery_notes"
                                rows="2"
                                required
                                placeholder="Describe qué completaste en este hito..."
                                class="w-full bg-white border-2 border-slate-300 px-3 py-2 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#2D6A4F]"
                            />
                            <input
                                v-model="submitMilestoneForm.delivery_url"
                                type="url"
                                placeholder="URL del repositorio, demo o evidencia (opcional)"
                                class="w-full bg-white border-2 border-slate-300 px-3 py-2 text-xs font-medium text-slate-900 focus:outline-none focus:border-[#2D6A4F]"
                            />
                            <div class="flex items-center justify-between">
                                <span v-if="submitMilestoneForm.errors.delivery_notes || submitMilestoneForm.errors.delivery_url" class="text-xs font-bold text-[#E85D75]">
                                    {{ submitMilestoneForm.errors.delivery_notes || submitMilestoneForm.errors.delivery_url }}
                                </span>
                                <button
                                    type="submit"
                                    :disabled="submitMilestoneForm.processing"
                                    class="ml-auto px-4 py-2 bg-[#2D6A4F] text-white text-xs font-black uppercase tracking-wider hover:bg-slate-900 transition-colors cursor-pointer disabled:opacity-50"
                                >
                                    {{ submitMilestoneForm.processing ? 'Enviando...' : 'Confirmar Entrega' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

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