<script setup>
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import StatsCard from '@/Components/Dashboards/StatsCard.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ProjectItem from '@/Components/Dashboards/ProjectItem.vue';
import ActivityItem from '@/Components/Dashboards/ActivityItem.vue';
import MilestoneItem from '@/Components/Dashboards/MilestoneItem.vue';

defineOptions({ layout: DashboardLayout });

const stats = ref([
    { label: 'PROYECTOS TOTALES', value: '24', change: '+12%', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', color: 'rose' },
    { label: 'PROYECTOS COMPLETADOS', value: '18', change: '+8%', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', color: 'green' },
    { label: 'PRESUPUESTO TOTAL', value: '$45.2K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', color: 'amber' },
    { label: 'USUARIOS ACTIVOS', value: '156', change: '+5%', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', color: 'violet' }
]);

const allProjects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', client: 'TECHCORP', budget: '$12,500', status: 'EN PROGRESO', progress: 65, team: 'SQUAD ALPHA', deadline: '2026-06-15', members: 5, priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', client: 'STARTUPX', budget: '$8,200', status: 'COMPLETADO', progress: 100, team: 'SQUAD BETA', deadline: '2026-05-20', members: 4, priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', client: 'DATAFLOW', budget: '$15,000', status: 'EN PROGRESO', progress: 30, team: 'SQUAD GAMMA', deadline: '2026-07-01', members: 6, priority: 'ALTA' },
    { id: 4, name: 'API INTEGRATION', client: 'CLOUDSYSTEMS', budget: '$5,500', status: 'PENDIENTE', progress: 0, team: 'SQUAD DELTA', deadline: '2026-06-30', members: 3, priority: 'BAJA' }
]);

const projectStats = ref({
    totalBudget: '$124,500',
    activeTeams: 8,
    completedProjects: 18,
    pendingMilestones: 12
});

const recentMilestones = ref([
    { id: 1, project: 'E-COMMERCE PLATFORM', milestone: 'FRONTEND COMPLETADO', date: '2026-05-28', status: 'COMPLETADO' },
    { id: 2, project: 'MOBILE APP', milestone: 'TESTING FINAL', date: '2026-05-20', status: 'COMPLETADO' },
    { id: 3, project: 'DASHBOARD ANALYTICS', milestone: 'DISEÑO UI/UX', date: '2026-06-05', status: 'EN PROGRESO' }
]);

const recentActivities = ref([
    { id: 1, action: 'NUEVO PROYECTO CREADO', project: 'BLOCKCHAIN WALLET', user: 'ADMIN', time: 'HACE 2 HORAS' },
    { id: 2, action: 'PROYECTO COMPLETADO', project: 'MOBILE APP', user: 'ADMIN', time: 'HACE 1 DIA' },
    { id: 3, action: 'USUARIO REGISTRADO', project: '-', user: 'CARLOS M.', time: 'HACE 3 DIAS' }
]);

onMounted(() => {
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' }
    );
});
</script>

<template>
    <Head title="Panel de Administración | Guayaba" />

    <SectionTitle 
        title="Panel de Administración" 
        subtitle="Bienvenido de vuelta, Administrador" 
    />

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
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
        <!-- Proyectos Recientes -->
        <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.3)]">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyectos Recientes</h2>
            </div>
            <div class="p-4 space-y-3">
                <ProjectItem 
                    v-for="project in allProjects" 
                    :key="project.id"
                    :project="project"
                />
            </div>
        </div>

        <!-- Actividad Reciente -->
        <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:shadow-[#2D6A4F]/20 transition-all duration-500 ease-out">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Actividad Reciente</h2>
            </div>
            <div class="p-4 space-y-3">
                <ActivityItem 
                    v-for="activity in recentActivities" 
                    :key="activity.id"
                    :activity="activity"
                    color="green"
                />
            </div>
        </div>
    </div>

    <!-- Hitos Recientes -->
    <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(45,106,79,0.25)]">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Hitos Recientes</h2>
        </div>
        <div class="p-4 space-y-3">
            <MilestoneItem 
                v-for="milestone in recentMilestones" 
                :key="milestone.id"
                :milestone="milestone"
            />
        </div>
    </div>
</template>

<style scoped>
/* Solo mantenemos el estilo para la animación GSAP ya que StatsCard tiene su propio scoped */
</style>