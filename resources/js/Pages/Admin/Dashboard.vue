<script setup>
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const stats = ref([
    { label: 'PROYECTOS TOTALES', value: '24', change: '+12%', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { label: 'PROYECTOS COMPLETADOS', value: '18', change: '+8%', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'PRESUPUESTO TOTAL', value: '$45.2K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'USUARIOS ACTIVOS', value: '156', change: '+5%', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' }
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
    pendingMilestones: 12,
    avgCompletionTime: '45 DIAS'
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
    gsap.fromTo('.brutal-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
});
</script>

<template>
    <Head title="Panel de Administración | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">PANEL DE ADMINISTRACION</h1>
        <p class="text-gray-500 font-mono mt-2">BIENVENIDO DE VUELTA, ADMINISTRADOR</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div v-for="(stat, idx) in stats" :key="idx" class="brutal-card bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5 hover:border-green-500 transition-all duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-xs font-mono group-hover:text-green-500">{{ stat.label }}</p>
                    <p class="text-white text-4xl font-black mt-1">{{ stat.value }}</p>
                    <span class="text-green-500 text-xs font-mono mt-1 inline-block">{{ stat.change }}</span>
                </div>
                <div class="w-12 h-12 border-2 border-gray-700 flex items-center justify-center group-hover:border-green-500 group-hover:bg-green-500/10">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
            <p class="text-gray-500 text-xs font-mono">PRESUPUESTO TOTAL</p>
            <p class="text-white text-2xl font-black mt-1">{{ projectStats.totalBudget }}</p>
        </div>
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
            <p class="text-gray-500 text-xs font-mono">EQUIPOS ACTIVOS</p>
            <p class="text-white text-2xl font-black mt-1">{{ projectStats.activeTeams }}</p>
        </div>
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
            <p class="text-gray-500 text-xs font-mono">PROYECTOS COMPLETADOS</p>
            <p class="text-white text-2xl font-black mt-1">{{ projectStats.completedProjects }}</p>
        </div>
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
            <p class="text-gray-500 text-xs font-mono">HITOS PENDIENTES</p>
            <p class="text-white text-2xl font-black mt-1">{{ projectStats.pendingMilestones }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
            <div class="border-b-2 border-gray-700 p-4">
                <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS RECIENTES</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="project in allProjects" :key="project.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-white font-bold">{{ project.name }}</p>
                            <p class="text-gray-500 text-xs font-mono mt-1">{{ project.client }} • {{ project.team }}</p>
                        </div>
                        <div class="text-right">
                            <span :class="[
                                'text-xs px-2 py-1 font-mono border',
                                project.status === 'COMPLETADO' ? 'border-green-500 text-green-500' :
                                project.status === 'EN PROGRESO' ? 'border-yellow-500 text-yellow-500' :
                                'border-red-500 text-red-500'
                            ]">{{ project.status }}</span>
                            <p class="text-gray-500 text-xs mt-1">{{ project.progress }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
            <div class="border-b-2 border-gray-700 p-4">
                <h2 class="text-white font-black text-xl tracking-tighter">ACTIVIDAD RECIENTE</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="activity in recentActivities" :key="activity.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 mt-1 bg-green-500"></div>
                        <div>
                            <p class="text-sm text-white font-mono">{{ activity.action }} <span class="text-red-500">{{ activity.project }}</span></p>
                            <p class="text-xs text-gray-600 font-mono mt-1">{{ activity.user }} • {{ activity.time }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.brutal-card {
    transition: all 0.3s ease;
}
.brutal-card:hover {
    transform: translateY(-4px);
}
</style>