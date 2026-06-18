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

const statusMap = {
    'COMPLETADO': { hover: 'hover:border-[#2D6A4F] hover:shadow-[#2D6A4F]/20 hover:bg-emerald-50/30', shadow: 'hover:shadow-[0_8px_25px_-8px_rgba(45,106,79,0.3)]', progress: 'bg-[#2D6A4F]', text: 'text-[#2D6A4F]' },
    'EN PROGRESO': { hover: 'hover:border-amber-400 hover:shadow-amber-400/20 hover:bg-amber-50/30', shadow: 'hover:shadow-[0_8px_25px_-8px_rgba(245,158,11,0.3)]', progress: 'bg-amber-500', text: 'text-amber-600' },
    'PENDIENTE': { hover: 'hover:border-rose-400 hover:shadow-rose-400/20 hover:bg-rose-50/30', shadow: 'hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.3)]', progress: 'bg-rose-500', text: 'text-rose-600' }
};

const getStatus = (status) => statusMap[status] || { hover: 'hover:border-slate-400 hover:shadow-slate-400/20', shadow: 'hover:shadow-[0_8px_25px_-8px_rgba(0,0,0,0.1)]', progress: 'bg-slate-500', text: 'text-slate-600' };

onMounted(() => {
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' }
    );
});
</script>

<template>
    <Head title="Panel de Administración | Guayaba" />

    <!-- Título -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4">
        <h1 class="text-slate-900 font-black text-5xl tracking-tighter uppercase">Panel de Administración</h1>
        <p class="text-slate-500 font-medium text-sm mt-1">Bienvenido de vuelta, Administrador</p>
    </div>

    <!-- Stats Cards (hover verde) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div v-for="(stat, idx) in stats" :key="idx" class="stat-card bg-white border-2 border-slate-300 p-5 hover:border-[#2D6A4F] shadow-lg hover:shadow-xl hover:shadow-[#2D6A4F]/20 transition-all duration-500 ease-out group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider transition-colors duration-500 ease-out group-hover:text-[#2D6A4F]">{{ stat.label }}</p>
                    <p class="text-slate-900 text-4xl font-bold mt-1 tracking-tighter">{{ stat.value }}</p>
                    <span class="text-[#2D6A4F] text-xs font-bold mt-2 inline-block border-2 border-[#2D6A4F] px-2 py-0.5 transition-all duration-300 ease-out group-hover:border-[#2D6A4F] group-hover:text-[#2D6A4F]">{{ stat.change }}</span>
                </div>
                <div class="w-12 h-12 border-2 border-slate-300 flex items-center justify-center transition-all duration-500 ease-out group-hover:border-[#2D6A4F] group-hover:bg-[#2D6A4F]">
                    <svg class="w-6 h-6 text-slate-500 transition-all duration-500 ease-out group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" :d="stat.icon" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats adicionales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border-2 border-slate-300 p-4 shadow-md hover:shadow-xl hover:shadow-[#2D6A4F]/20 transition-all duration-500 ease-out">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Presupuesto Total</p>
            <p class="text-slate-900 text-2xl font-bold mt-1">{{ projectStats.totalBudget }}</p>
        </div>
        <div class="bg-white border-2 border-slate-300 p-4 shadow-md hover:shadow-xl hover:shadow-amber-500/20 transition-all duration-500 ease-out">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Equipos Activos</p>
            <p class="text-slate-900 text-2xl font-bold mt-1">{{ projectStats.activeTeams }}</p>
        </div>
        <div class="bg-white border-2 border-slate-300 p-4 shadow-md hover:shadow-xl hover:shadow-violet-500/20 transition-all duration-500 ease-out">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Proyectos Completados</p>
            <p class="text-slate-900 text-2xl font-bold mt-1">{{ projectStats.completedProjects }}</p>
        </div>
        <div class="bg-white border-2 border-slate-300 p-4 shadow-md hover:shadow-xl hover:shadow-[#2D6A4F]/20 transition-all duration-500 ease-out">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Hitos Pendientes</p>
            <p class="text-slate-900 text-2xl font-bold mt-1">{{ projectStats.pendingMilestones }}</p>
        </div>
    </div>

    <!-- Proyectos y Actividad -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Proyectos Recientes -->
        <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.3)]">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Proyectos Recientes</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="project in allProjects" :key="project.id"
                     class="group border-2 border-slate-200 p-3 transition-all duration-400 ease-out"
                     :class="[getStatus(project.status).hover, getStatus(project.status).shadow]">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-slate-900 font-bold tracking-tight">{{ project.name }}</p>
                            <p class="text-slate-500 text-xs mt-1">{{ project.client }} • {{ project.team }}</p>
                        </div>
                        <div class="text-right">
                            <span :class="[
                                'text-[10px] px-2 py-1 font-bold uppercase tracking-wider border-2 transition-all duration-300 ease-out',
                                project.status === 'COMPLETADO' ? 'border-[#2D6A4F] text-[#2D6A4F] group-hover:bg-emerald-50' :
                                project.status === 'EN PROGRESO' ? 'border-amber-500 text-amber-600 group-hover:bg-amber-50' :
                                'border-rose-500 text-rose-600 group-hover:bg-rose-50'
                            ]">{{ project.status }}</span>
                            <div class="mt-2 flex items-center gap-2 justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="w-20 h-1.5 bg-slate-200 overflow-hidden">
                                    <div class="h-full transition-all duration-700 ease-out"
                                         :class="[getStatus(project.status).progress]"
                                         :style="{ width: project.progress + '%' }"></div>
                                </div>
                                <span class="text-xs font-bold transition-colors duration-300"
                                     :class="[getStatus(project.status).text]">{{ project.progress }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actividad Reciente (VERDE) -->
        <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-xl hover:shadow-[#2D6A4F]/20 transition-all duration-500 ease-out">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Actividad Reciente</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="activity in recentActivities" :key="activity.id" class="border-2 border-slate-200 p-3 transition-all duration-400 ease-out hover:border-[#2D6A4F] hover:bg-emerald-50/30 hover:shadow-[0_4px_15px_-6px_rgba(45,106,79,0.2)]">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 mt-1 bg-[#2D6A4F] transition-all duration-300 ease-out hover:scale-150"></div>
                        <div>
                            <p class="text-sm text-slate-800 font-bold uppercase tracking-wide">{{ activity.action }} <span class="text-[#2D6A4F] transition-all duration-300 ease-out">{{ activity.project }}</span></p>
                            <p class="text-xs text-slate-500 mt-1">{{ activity.user }} • {{ activity.time }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hitos Recientes -->
    <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(45,106,79,0.25)]">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Hitos Recientes</h2>
        </div>
        <div class="p-4 space-y-3">
            <div v-for="milestone in recentMilestones" :key="milestone.id"
                 class="group border-2 border-slate-200 p-3 transition-all duration-400 ease-out"
                 :class="[getStatus(milestone.status).hover, getStatus(milestone.status).shadow]">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-slate-900 font-bold tracking-tight">{{ milestone.project }}</p>
                        <p class="text-slate-500 text-xs mt-1">{{ milestone.milestone }}</p>
                    </div>
                    <div class="text-right">
                        <span :class="[
                            'text-[10px] px-2 py-1 font-bold uppercase tracking-wider border-2 transition-all duration-300 ease-out',
                            milestone.status === 'COMPLETADO' ? 'border-[#2D6A4F] text-[#2D6A4F] group-hover:bg-emerald-50' :
                            'border-amber-500 text-amber-600 group-hover:bg-amber-50'
                        ]">{{ milestone.status }}</span>
                        <p class="text-slate-500 text-xs mt-1">{{ milestone.date }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.stat-card:hover {
    transform: translateY(-3px);
}
</style>