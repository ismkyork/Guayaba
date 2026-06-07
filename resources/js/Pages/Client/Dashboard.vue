<script setup>
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

// Magia de Inertia: Envolvemos esta página en el layout universal
defineOptions({ layout: DashboardLayout });

// ========== DATOS PRINCIPALES ==========
const stats = ref([
    { label: 'PROYECTOS ACTIVOS', value: '4', change: '+2', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
    { label: 'COMPLETADOS', value: '3', change: '+1', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'PRESUPUESTO INVERTIDO', value: '$45.5K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }
]);

const projects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', squad: 'SQUAD ALPHA', budget: '$12,500', progress: 65, nextMilestone: 'FRONTEND - SEMANA 2', dueDate: '2026-06-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', squad: 'SQUAD BETA', budget: '$8,200', progress: 40, nextMilestone: 'BACKEND API', dueDate: '2026-06-30', status: 'EN PROGRESO', priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', squad: 'SQUAD GAMMA', budget: '$15,000', progress: 20, nextMilestone: 'DISENO UI/UX', dueDate: '2026-07-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 4, name: 'PAYMENT GATEWAY', squad: 'SQUAD ZETA', budget: '$9,800', progress: 75, nextMilestone: 'INTEGRACION API', dueDate: '2026-06-10', status: 'EN PROGRESO', priority: 'CRITICA' }
]);

const completedProjects = ref([
    { id: 5, name: 'LANDING PAGE', squad: 'SQUAD DELTA', budget: '$3,500', completedDate: '2026-04-15', rating: 5 },
    { id: 6, name: 'CRM INTEGRATION', squad: 'SQUAD ALPHA', budget: '$7,200', completedDate: '2026-03-10', rating: 4.8 },
    { id: 7, name: 'ANALYTICS DASHBOARD', squad: 'SQUAD GAMMA', budget: '$9,800', completedDate: '2026-02-20', rating: 5 }
]);

const invoices = ref([
    { id: 'INV-001', project: 'E-COMMERCE PLATFORM', amount: '$6,250', date: '2026-05-15', status: 'PAGADO' },
    { id: 'INV-002', project: 'MOBILE APP', amount: '$4,100', date: '2026-05-01', status: 'PAGADO' },
    { id: 'INV-003', project: 'E-COMMERCE PLATFORM', amount: '$6,250', date: '2026-06-01', status: 'PENDIENTE' },
    { id: 'INV-004', project: 'PAYMENT GATEWAY', amount: '$4,900', date: '2026-06-05', status: 'PENDIENTE' }
]);

onMounted(() => {
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
});
</script>

<template>
    <Head title="Mi Panel | Cliente" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">MIS PROYECTOS</h1>
        <p class="text-gray-500 font-mono mt-2">SEGUIMIENTO Y GESTION DE TUS PROYECTOS ACTIVOS</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div v-for="(stat, idx) in stats" :key="idx" class="stat-card bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5 hover:border-green-500 transition-all duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-xs font-mono group-hover:text-green-500">{{ stat.label }}</p>
                    <p class="text-white text-3xl font-black mt-1">{{ stat.value }}</p>
                    <span class="text-green-500 text-xs font-mono mt-1 inline-block">{{ stat.change }}</span>
                </div>
                <div class="w-12 h-12 border-2 border-gray-700 flex items-center justify-center group-hover:border-green-500">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-900/60 mb-6 backdrop-blur-sm border-2 border-gray-700">
        <div class="border-b-2 border-gray-700 p-4">
            <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS ACTIVOS</h2>
        </div>
        <div class="overflow-x-auto p-4">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-700">
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROYECTO</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">EQUIPO</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PRESUPUESTO</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROGRESO</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROXIMO HITO</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PRIORIDAD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="project in projects" :key="project.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-3 px-4 text-white font-bold">{{ project.name }}</td>
                        <td class="py-3 px-4 text-gray-400">{{ project.squad }}</td>
                        <td class="py-3 px-4 text-white font-bold">{{ project.budget }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-gray-800">
                                    <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ project.progress }}%</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-400">{{ project.nextMilestone }}</td>
                        <td class="py-3 px-4">
                            <span :class="['text-xs px-2 py-1 border', project.priority === 'CRITICA' ? 'border-red-500 text-red-500' : project.priority === 'ALTA' ? 'border-orange-500 text-orange-500' : 'border-yellow-500 text-yellow-500']">
                                {{ project.priority }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
            <div class="border-b-2 border-gray-700 p-4">
                <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS COMPLETADOS</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="project in completedProjects" :key="project.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-bold text-white">{{ project.name }}</p>
                            <p class="text-xs text-gray-500 font-mono">{{ project.squad }} • {{ project.completedDate }}</p>
                        </div>
                        <div class="flex gap-1 text-yellow-500">
                            <span v-for="star in 5" :key="star">★</span>
                            <span class="text-xs text-gray-500 ml-2">{{ project.rating }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
            <div class="border-b-2 border-gray-700 p-4">
                <h2 class="text-white font-black text-xl tracking-tighter">FACTURAS RECIENTES</h2>
            </div>
            <div class="p-4 space-y-3">
                <div v-for="invoice in invoices" :key="invoice.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-bold text-white">{{ invoice.project }}</p>
                            <p class="text-xs text-gray-500 font-mono">{{ invoice.id }} • {{ invoice.date }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-white">{{ invoice.amount }}</p>
                            <span :class="['text-xs px-2 py-0.5 border', invoice.status === 'PAGADO' ? 'border-green-500 text-green-500' : 'border-yellow-500 text-yellow-500']">{{ invoice.status }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}
</style>