<script setup>
import { computed, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import StatsCard from '@/Components/Dashboards/StatsCard.vue';
import ActiveProjectCard from '@/Components/Dashboards/ActiveProjectCard.vue';
import SquadMembersList from '@/Components/Dashboards/SquadMembersList.vue';
import ListCard from '@/Components/Dashboards/ListCard.vue';
import TaskItem from '@/Components/Dashboards/TaskItem.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    managedSquadId: { type: Number, default: null },
    squadMembers: { type: Array, default: () => [] },
    isSquadLeader: { type: Boolean, default: false },
    activeProject: { type: Object, default: null },
    tasks: { type: Array, default: () => [] },
    summary: { 
        type: Object, 
        default: () => ({ 
            earnings: '$0', 
            inProgress: '$0', 
            activeProjects: 0, 
            pendingTasks: 0,
            earningsChange: '0%', 
            inProgressChange: '0%', 
            projectsChange: '0%', 
            tasksChange: '0%'
        }) 
    }
});

const isLeader = computed(() => props.isSquadLeader);

const projectData = computed(() => props.activeProject ?? {
    name: 'SIN PROYECTO ACTIVO',
    client: 'SIN ASIGNAR',
    budget: 'A CONVENIR',
    description: 'AÚN NO TIENES UN PROYECTO ASIGNADO A TU ESCUADRÓN.',
    progress: 0,
});

const stats = computed(() => [
    { 
        label: 'GANANCIAS', 
        value: props.summary.earnings, 
        change: props.summary.earningsChange, 
        icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 
        color: 'green' 
    },
    { 
        label: 'EN PROCESO', 
        value: props.summary.inProgress, 
        change: props.summary.inProgressChange, 
        icon: 'M12 8v4l3 3M12 2a10 10 0 100 20 10 10 0 000-20z', 
        color: 'amber' 
    },
    { 
        label: 'PROYECTOS ACTIVOS', 
        value: String(props.summary.activeProjects), 
        change: props.summary.projectsChange, 
        icon: 'M8 9l3 3-3 3m5-6h4', 
        color: 'violet' 
    },
    { 
        label: 'PENDIENTES', 
        value: String(props.summary.pendingTasks), 
        change: props.summary.tasksChange, 
        icon: 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 
        color: 'rose' 
    }
]);

const markTask = (taskId) => {
    // Lógica para marcar la tarea como completada
};

onMounted(() => {
    gsap.fromTo('.stat-card',
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
});
</script>

<template>
    <Head title="Mi Trabajo | Developer" />

    <SectionTitle
        title="Mi Trabajo"
        subtitle="Resumen de tu actividad y progreso"
    />

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        <StatsCard
            v-for="stat in stats"
            :key="stat.label"
            :label="stat.label"
            :value="stat.value"
            :change="stat.change"
            :icon="stat.icon"
            :color="stat.color"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <ActiveProjectCard
            :project="projectData"
            :show-badge="false"
        />
        <SquadMembersList
            :members="squadMembers"
            :squad-id="managedSquadId"
            :is-leader="isLeader"
        />
    </div>

    <ListCard title="Mis Tareas" color="green">
        <!-- Mostramos las tareas si existen -->
        <TaskItem
            v-for="task in tasks"
            :key="task.id"
            :task="task"
            @markTask="markTask"
        />
        
        <!-- Mensaje si no hay tareas asignadas -->
        <div v-if="tasks.length === 0" class="text-center py-10 border-2 border-dashed border-slate-300 bg-slate-50">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <p class="text-slate-500 font-black uppercase tracking-wider text-sm">No tienes tareas pendientes</p>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase">Disfruta tu día libre</p>
        </div>
    </ListCard>
</template>

<style scoped>
.stat-card {
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-4px);
}
</style>