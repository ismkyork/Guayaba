<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const projects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', squad: 'SQUAD ALPHA', budget: '$12,500', progress: 65, nextMilestone: 'FRONTEND - SEMANA 2', dueDate: '2026-06-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', squad: 'SQUAD BETA', budget: '$8,200', progress: 40, nextMilestone: 'BACKEND API', dueDate: '2026-06-30', status: 'EN PROGRESO', priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', squad: 'SQUAD GAMMA', budget: '$15,000', progress: 20, nextMilestone: 'DISENO UI/UX', dueDate: '2026-07-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 4, name: 'PAYMENT GATEWAY', squad: 'SQUAD ZETA', budget: '$9,800', progress: 75, nextMilestone: 'INTEGRACION API', dueDate: '2026-06-10', status: 'EN PROGRESO', priority: 'CRITICA' }
]);
</script>

<template>
    <Head title="Proyectos | Cliente" />

    <div class="mb-8 border-l-4 border-green-500 pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-white font-black text-4xl tracking-tighter">DETALLE DE PROYECTOS</h1>
            <p class="text-gray-500 font-mono mt-2">INFORMACION DETALLADA DE TUS PROYECTOS</p>
        </div>
        <Link :href="route('client.projects.create')" class="px-4 py-2 bg-green-500 text-black font-black hover:bg-green-400 border-2 border-green-500 transition text-sm">
            + NUEVO PROYECTO
        </Link>
    </div>

    <!-- PROYECTOS ACTIVOS -->
    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 mb-8">
        <div class="p-4 space-y-4">
            <div v-for="project in projects" :key="project.id" class="border border-gray-800 p-4 hover:border-green-500 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-lg font-bold text-white">{{ project.name }}</h3>
                        <p class="text-sm text-gray-500 font-mono">{{ project.squad }} | VENCE: {{ project.dueDate }} | PRIORIDAD: <span :class="project.priority === 'CRITICA' ? 'text-red-500' : project.priority === 'ALTA' ? 'text-orange-500' : 'text-yellow-500'">{{ project.priority }}</span></p>
                    </div>
                    <span class="text-sm font-bold text-white bg-gray-800 px-3 py-1 border border-gray-700">{{ project.budget }}</span>
                </div>
                <div class="mb-3">
                    <div class="flex justify-between text-sm text-gray-400 font-mono mb-1">
                        <span>PROGRESO</span>
                        <span class="text-green-500">{{ project.progress }}%</span>
                    </div>
                    <div class="w-full h-2 bg-gray-800">
                        <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-500 font-mono">PROXIMO HITO: {{ project.nextMilestone }}</p>
                    <button class="text-sm text-green-500 hover:text-green-400">VER DETALLES →</button>
                </div>
            </div>
        </div>
    </div>
</template>