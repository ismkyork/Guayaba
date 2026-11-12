<script setup>
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';

defineOptions({ layout: DashboardLayout });

const highlightedId = ref(null);

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('highlight');
    if (id) {
        highlightedId.value = Number(id);
        setTimeout(() => {
            const row = document.getElementById(`row-${id}`);
            if (row) {
                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 200);
    }
});

// Recibimos los proyectos directamente desde el DashboardController a través de Inertia
const props = defineProps({
    allProjects: {
        type: Array,
        required: true,
        default: () => []
    }
});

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
            <tr 
                :id="`row-${project.id}`"
                :class="highlightedId === project.id 
                    ? 'bg-amber-100/80 ring-2 ring-amber-400 transition-all duration-1000' 
                    : 'border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]'">
                <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ project.id }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ project.name }}</td>
                <td class="py-4 px-5 text-slate-600">{{ project.client }}</td>
                <td class="py-4 px-5 text-slate-600">{{ project.team }}</td>
                <td class="py-4 px-5 text-slate-600 font-bold">{{ project.members }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ project.budget }}</td>
                <td class="py-4 px-5 whitespace-nowrap">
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