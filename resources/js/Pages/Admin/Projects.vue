<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const allProjects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', client: 'TECHCORP', budget: '$12,500', status: 'EN PROGRESO', progress: 65, team: 'SQUAD ALPHA', deadline: '2026-06-15', members: 5, priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', client: 'STARTUPX', budget: '$8,200', status: 'COMPLETADO', progress: 100, team: 'SQUAD BETA', deadline: '2026-05-20', members: 4, priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', client: 'DATAFLOW', budget: '$15,000', status: 'EN PROGRESO', progress: 30, team: 'SQUAD GAMMA', deadline: '2026-07-01', members: 6, priority: 'ALTA' },
    { id: 4, name: 'API INTEGRATION', client: 'CLOUDSYSTEMS', budget: '$5,500', status: 'PENDIENTE', progress: 0, team: 'SQUAD DELTA', deadline: '2026-06-30', members: 3, priority: 'BAJA' },
    { id: 5, name: 'CRM SYSTEM', client: 'SALESFORCE', budget: '$22,000', status: 'EN PROGRESO', progress: 45, team: 'SQUAD EPSILON', deadline: '2026-07-20', members: 7, priority: 'CRITICA' },
    { id: 6, name: 'PAYMENT GATEWAY', client: 'FINTRUST', budget: '$9,800', status: 'EN PROGRESO', progress: 75, team: 'SQUAD ZETA', deadline: '2026-06-10', members: 4, priority: 'ALTA' }
]);
</script>

<template>
    <Head title="Gestión de Proyectos | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">GESTION DE PROYECTOS</h1>
        <p class="text-gray-500 font-mono mt-2">ADMINISTRA TODOS LOS PROYECTOS DE LA PLATAFORMA</p>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
        <div class="overflow-x-auto p-4">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-700">
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ID</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PROYECTO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">CLIENTE</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">EQUIPO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">MIEMBROS</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PRESUPUESTO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ESTADO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PROGRESO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PRIORIDAD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="project in allProjects" :key="project.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-3 px-4 text-gray-500 font-mono">#{{ project.id }}</td>
                        <td class="py-3 px-4 text-white font-bold">{{ project.name }}</td>
                        <td class="py-3 px-4 text-gray-400">{{ project.client }}</td>
                        <td class="py-3 px-4 text-gray-400">{{ project.team }}</td>
                        <td class="py-3 px-4 text-gray-400">{{ project.members }}</td>
                        <td class="py-3 px-4 text-white font-bold">{{ project.budget }}</td>
                        <td class="py-3 px-4">
                            <span :class="[
                                'text-xs px-2 py-1 font-mono border',
                                project.status === 'COMPLETADO' ? 'border-green-500 text-green-500' :
                                project.status === 'EN PROGRESO' ? 'border-yellow-500 text-yellow-500' :
                                'border-red-500 text-red-500'
                            ]">{{ project.status }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-gray-800">
                                    <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                                </div>
                                <span class="text-gray-500 text-xs">{{ project.progress }}%</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span :class="[
                                'text-xs px-2 py-1 font-mono',
                                project.priority === 'CRITICA' ? 'text-red-500' :
                                project.priority === 'ALTA' ? 'text-orange-500' :
                                project.priority === 'MEDIA' ? 'text-yellow-500' : 'text-green-500'
                            ]">{{ project.priority }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>