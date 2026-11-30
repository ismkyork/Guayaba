<script setup>
import { computed, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import StatsCard from '@/Components/Dashboards/StatsCard.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ProjectItem from '@/Components/Dashboards/ProjectItem.vue';
import ActivityItem from '@/Components/Dashboards/ActivityItem.vue';
import MilestoneItem from '@/Components/Dashboards/MilestoneItem.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    summary: {
        type: Object,
        default: () => ({
            totalProjects: 0,
            completedProjects: 0,
            activeProjects: 0,
            totalBudget: '$0',
            activeUsers: 0,
            totalSquads: 0,
            pendingMilestones: 0,
            projectChange: '0%',
            completedChange: '0%',
            budgetChange: '0%',
            userChange: '0%'
        })
    },
    allProjects: {
        type: Array,
        default: () => []
    },
    recentMilestones: {
        type: Array,
        default: () => []
    },
    recentActivities: {
        type: Array,
        default: () => []
    }
});

const stats = computed(() => [
    { 
        label: 'PROYECTOS TOTALES', 
        value: String(props.summary?.totalProjects ?? 0), 
        change: props.summary?.projectChange, // Asignado
        icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 
        color: 'rose' 
    },
    { 
        label: 'PROYECTOS COMPLETADOS', 
        value: String(props.summary?.completedProjects ?? 0), 
        change: props.summary?.completedChange, // Asignado
        icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 
        color: 'green' 
    },
    { 
        label: 'PRESUPUESTO TOTAL', 
        value: props.summary?.totalBudget ?? '$0', 
        change: props.summary?.budgetChange, // Asignado
        icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 
        color: 'amber' 
    },
    { 
        label: 'USUARIOS ACTIVOS', 
        value: String(props.summary?.activeUsers ?? 0), 
        change: props.summary?.userChange, // Asignado
        icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 
        color: 'violet' 
    }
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