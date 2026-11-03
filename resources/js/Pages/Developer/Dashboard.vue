<script setup>
import { ref, onMounted, computed } from 'vue';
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
    managedSquadId: {
        type: Number,
        default: null
    },
    squadMembers: {
        type: Array,
        default: () => []
    },
    isSquadLeader: {
        type: Boolean,
        default: false
    },
    activeProject: {
        type: Object,
        default: null
    }
});

const isLeader = computed(() => props.managedSquadId !== null);

// Fallback para no romper la tarjeta si el usuario aún no tiene proyecto asignado.
const projectData = computed(() => props.activeProject ?? {
    name: 'SIN PROYECTO ACTIVO',
    client: 'SIN ASIGNAR',
    budget: 'A CONVENIR',
    description: 'AÚN NO TIENES UN PROYECTO ASIGNADO A TU ESCUADRÓN.',
    progress: 0,
});

// Las tareas siguen mockeadas hasta conectar milestones.
const tasks = ref([
    { id: 1, name: 'DISENAR COMPONENTES PRINCIPALES', completed: true, dueDate: '2026-05-20' },
    { id: 2, name: 'IMPLEMENTAR AUTENTICACION', completed: true, dueDate: '2026-05-22' },
    { id: 3, name: 'CREAR API DE PRODUCTOS', completed: false, dueDate: '2026-05-28' },
    { id: 4, name: 'INTEGRAR PASARELA DE PAGOS', completed: false, dueDate: '2026-06-02' },
    { id: 5, name: 'PRUEBAS DE RENDIMIENTO', completed: false, dueDate: '2026-06-08' }
]);

const stats = ref([
    { label: 'GANANCIAS', value: '342,5k $', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', color: 'green' },
    { label: 'EN PROCESO', value: '128,2K $', icon: 'M12 8v4l3 3M12 2a10 10 0 100 20 10 10 0 000-20z', color: 'amber' },
    { label: 'PROYECTOS ACTIVOS', value: '2', icon: 'M8 9l3 3-3 3m5-6h4', color: 'violet' },
    { label: 'PENDIENTES', value: '4', icon: 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', color: 'rose' }
]);

const markTask = (taskId) => {
    const task = tasks.value.find(t => t.id === taskId);
    if (task) task.completed = true;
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
            :change="undefined"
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

    <ListCard title="Mis Tareas" color="green" empty-message="No tienes tareas pendientes">
        <TaskItem
            v-for="task in tasks"
            :key="task.id"
            :task="task"
            @markTask="markTask"
        />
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