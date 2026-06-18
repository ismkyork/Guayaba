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

// Helpers
const statusMap = {
    'COMPLETADO': 'border-emerald-400 text-emerald-600 bg-emerald-50/60',
    'EN PROGRESO': 'border-amber-400 text-amber-600 bg-amber-50/60',
    'PENDIENTE': 'border-rose-400 text-rose-600 bg-rose-50/60'
};

const priorityMap = {
    'CRITICA': 'border-rose-400 text-rose-600 bg-rose-50/60',
    'ALTA': 'border-orange-400 text-orange-600 bg-orange-50/60',
    'MEDIA': 'border-amber-400 text-amber-600 bg-amber-50/60',
    'BAJA': 'border-emerald-400 text-emerald-600 bg-emerald-50/60'
};

const getStatus = (status) => statusMap[status] || 'border-slate-400 text-slate-500 bg-slate-50/60';
const getPriority = (priority) => priorityMap[priority] || 'border-slate-400 text-slate-500 bg-slate-50/60';
</script>

<template>
    <Head title="Gestión de Proyectos | Admin" />

    <!-- Título sección -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">Gestión de Proyectos</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Administra todos los proyectos de la plataforma</p>
        </div>
        <button class="px-4 py-2 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 shadow-lg shadow-[#E85D75]/25 text-sm uppercase tracking-wider">
            + Nuevo Proyecto
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 ease-out hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)]">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-black text-xl tracking-tighter uppercase">Proyectos Registrados</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-300 bg-slate-50">
                        <th v-for="col in ['ID','Proyecto','Cliente','Equipo','Miembros','Presupuesto','Estado','Progreso','Prioridad']" :key="col"
                            class="text-left py-3 px-5 text-slate-600 text-xs font-black uppercase tracking-wider">
                            {{ col }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="project in allProjects" :key="project.id"
                        class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
                        <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ project.id }}</td>
                        <td class="py-4 px-5 text-slate-900 font-black">{{ project.name }}</td>
                        <td class="py-4 px-5 text-slate-600">{{ project.client }}</td>
                        <td class="py-4 px-5 text-slate-600">{{ project.team }}</td>
                        <td class="py-4 px-5 text-slate-600 font-bold">{{ project.members }}</td>
                        <td class="py-4 px-5 text-slate-900 font-black">{{ project.budget }}</td>
                        <td class="py-4 px-5">
                            <span :class="['text-[10px] px-2 py-1 font-black uppercase tracking-wider border-2', getStatus(project.status)]">
                                {{ project.status }}
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: project.progress + '%' }"></div>
                                </div>
                                <span class="text-slate-500 text-xs font-black">{{ project.progress }}%</span>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <span :class="['text-[10px] px-2 py-1 font-black uppercase tracking-wider border-2', getPriority(project.priority)]">
                                {{ project.priority }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div v-if="allProjects.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-t-2 border-slate-200 p-4">
            No hay proyectos registrados
        </div>
    </div>
</template>