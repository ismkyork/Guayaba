<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

// Envolvemos esta vista en el cascarón
defineOptions({ layout: DashboardLayout });

// Datos específicos de esta vista
const activeProject = ref({
    id: 1,
    name: 'E-COMMERCE PLATFORM',
    client: 'TECHCORP',
    budget: '$12,500',
    progress: 65,
    description: 'PLATAFORMA DE COMERCIO ELECTRONICO CON CARRITO DE COMPRAS, PASARELA DE PAGOS Y PANEL DE ADMINISTRACION.',
    milestones: [
        { name: 'CONFIGURACION INICIAL', completed: true, date: '2026-05-15', description: 'SETUP DE ENTORNO, BASE DE DATOS Y AUTENTICACION' },
        { name: 'DESARROLLO FRONTEND', completed: true, date: '2026-05-22', description: 'MAQUETACION DE COMPONENTES Y VISTAS PRINCIPALES' },
        { name: 'INTEGRACION BACKEND', completed: false, date: '2026-05-29', description: 'API REST Y CONEXION CON FRONTEND' },
        { name: 'TESTING Y QA', completed: false, date: '2026-06-05', description: 'PRUEBAS UNITARIAS Y DE INTEGRACION' },
        { name: 'DESPLIEGUE', completed: false, date: '2026-06-12', description: 'DEPLOY A PRODUCCION Y MONITOREO' }
    ],
    team: [
        { name: 'MAYKEL', role: 'LIDER TECNICO', avatar: 'M' },
        { name: 'BEYKER', role: 'BACKEND', avatar: 'B' },
        { name: 'LUNA', role: 'BACKEND', avatar: 'L' },
        { name: 'FERNANDO', role: 'FRONTEND', avatar: 'F' },
        { name: 'JESUS', role: 'FRONTEND', avatar: 'J' }
    ]
});
</script>

<template>
    <Head title="Proyectos | Developer" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">DETALLE DEL PROYECTO</h1>
        <p class="text-gray-500 font-mono mt-2">{{ activeProject.name }} - {{ activeProject.client }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
            <h3 class="text-lg font-black text-white tracking-tighter mb-4">HITOS DEL PROYECTO</h3>
            <div class="space-y-4">
                <div v-for="(milestone, idx) in activeProject.milestones" :key="idx" class="flex items-start gap-3 p-3 border border-gray-800 hover:border-green-500 transition">
                    <div :class="[
                        'w-8 h-8 border-2 flex items-center justify-center flex-shrink-0',
                        milestone.completed ? 'border-green-500 bg-green-500' : 'border-gray-600'
                    ]">
                        <svg v-if="milestone.completed" class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span v-else class="text-xs text-gray-500 font-mono">{{ idx + 1 }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center">
                            <p class="text-sm font-bold text-white">{{ milestone.name }}</p>
                            <span :class="[
                                'text-xs px-2 py-0.5 border font-mono',
                                milestone.completed ? 'border-green-500 text-green-500' : 'border-yellow-500 text-yellow-500'
                            ]">{{ milestone.completed ? 'COMPLETADO' : 'PENDIENTE' }}</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ milestone.description }}</p>
                        <p class="text-xs text-gray-600 mt-1">FECHA ESTIMADA: {{ milestone.date }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                <h3 class="text-lg font-black text-white tracking-tighter mb-3">EQUIPO ASIGNADO</h3>
                <div class="space-y-3">
                    <div v-for="member in activeProject.team" :key="member.name" class="flex items-center gap-3">
                        <div class="w-8 h-8 border-2 border-green-500 flex items-center justify-center bg-gray-900">
                            <span class="text-green-500 font-black text-xs">{{ member.avatar }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ member.name }}</p>
                            <p class="text-xs text-gray-500 font-mono">{{ member.role }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                <h3 class="text-lg font-black text-white tracking-tighter mb-3">RESUMEN</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 font-mono">PROGRESO TOTAL</span>
                        <span class="text-sm font-bold text-white">{{ activeProject.progress }}%</span>
                    </div>
                    <div class="w-full h-2 bg-gray-800">
                        <div class="h-full bg-green-500" :style="{ width: activeProject.progress + '%' }"></div>
                    </div>
                    <div class="flex justify-between mt-3">
                        <span class="text-sm text-gray-500 font-mono">HITOS COMPLETADOS</span>
                        <span class="text-sm font-bold text-white">{{ activeProject.milestones.filter(m => m.completed).length }}/{{ activeProject.milestones.length }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 font-mono">CLIENTE</span>
                        <span class="text-sm font-bold text-white">{{ activeProject.client }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 font-mono">PRESUPUESTO</span>
                        <span class="text-sm font-bold text-white">{{ activeProject.budget }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>