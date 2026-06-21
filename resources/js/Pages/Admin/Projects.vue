<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';

defineOptions({ layout: DashboardLayout });

const allProjects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', client: 'TECHCORP', budget: '$12,500', status: 'EN PROGRESO', progress: 65, team: 'SQUAD ALPHA', deadline: '2026-06-15', members: 5, priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', client: 'STARTUPX', budget: '$8,200', status: 'COMPLETADO', progress: 100, team: 'SQUAD BETA', deadline: '2026-05-20', members: 4, priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', client: 'DATAFLOW', budget: '$15,000', status: 'EN PROGRESO', progress: 30, team: 'SQUAD GAMMA', deadline: '2026-07-01', members: 6, priority: 'ALTA' },
    { id: 4, name: 'API INTEGRATION', client: 'CLOUDSYSTEMS', budget: '$5,500', status: 'PENDIENTE', progress: 0, team: 'SQUAD DELTA', deadline: '2026-06-30', members: 3, priority: 'BAJA' },
    { id: 5, name: 'CRM SYSTEM', client: 'SALESFORCE', budget: '$22,000', status: 'EN PROGRESO', progress: 45, team: 'SQUAD EPSILON', deadline: '2026-07-20', members: 7, priority: 'CRITICA' },
    { id: 6, name: 'PAYMENT GATEWAY', client: 'FINTRUST', budget: '$9,800', status: 'EN PROGRESO', progress: 75, team: 'SQUAD ZETA', deadline: '2026-06-10', members: 4, priority: 'ALTA' }
]);

const headers = ['ID', 'Proyecto', 'Cliente', 'Equipo', 'Miembros', 'Presupuesto', 'Estado', 'Progreso', 'Prioridad'];
</script>

<template>
    <Head title="Gestión de Proyectos | Admin" />

    <SectionTitle 
        title="Gestión de Proyectos" 
        subtitle="Administra todos los proyectos de la plataforma"
        actionText="+ Nuevo Proyecto"
    />

    <DataTable 
        title="Proyectos Registrados"
        :headers="headers"
        :rows="allProjects"
        empty-message="No hay proyectos registrados"
    >
        <template #row="{ row: project }">
            <tr class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
                <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ project.id }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ project.name }}</td>
                <td class="py-4 px-5 text-slate-600">{{ project.client }}</td>
                <td class="py-4 px-5 text-slate-600">{{ project.team }}</td>
                <td class="py-4 px-5 text-slate-600 font-bold">{{ project.members }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ project.budget }}</td>
                <td class="py-4 px-5">
                    <StatusBadge :status="project.status" />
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
                    <StatusBadge :status="project.priority" type="priority" />
                </td>
            </tr>
        </template>
    </DataTable>
</template>