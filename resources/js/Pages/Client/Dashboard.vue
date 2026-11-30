<script setup>
import { computed, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import StatsCard from '@/Components/Dashboards/StatsCard.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';
import ListCard from '@/Components/Dashboards/ListCard.vue';
import CompletedProjectCard from '@/Components/Dashboards/CompletedProjectCard.vue';
import InvoiceCard from '@/Components/Dashboards/InvoiceCard.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    summary: {
        type: Object,
        default: () => ({ activeCount: 0, completedCount: 0, investedBudget: '$0' }),
    },
    activeProjects: {
        type: Array,
        default: () => [],
    },
    completedProjects: {
        type: Array,
        default: () => [],
    },
    invoices: {
        type: Array,
        default: () => [],
    },
});

const stats = computed(() => [
    {
        label: 'PROYECTOS ACTIVOS',
        value: String(props.summary.activeCount),
        change: 'EN CURSO',
        icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        color: 'rose',
    },
    {
        label: 'COMPLETADOS',
        value: String(props.summary.completedCount),
        change: 'FINALIZADOS',
        icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        color: 'green',
    },
    {
        label: 'PRESUPUESTO INVERTIDO',
        value: props.summary.investedBudget,
        change: 'ESCROW / HITOS',
        icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        color: 'amber',
    },
]);

const activeHeaders = ['Proyecto', 'Equipo', 'Presupuesto', 'Progreso', 'Próximo Hito', 'Prioridad'];

onMounted(() => {
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
});
</script>

<template>
    <Head title="Mi Panel | Cliente" />

    <SectionTitle 
        title="Mis Proyectos" 
        subtitle="Seguimiento y gestión de tus proyectos activos"
    />

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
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

    <!-- Proyectos Activos (Tabla) -->
    <div class="mb-8">
        <DataTable 
            title="Proyectos Activos"
            :headers="activeHeaders"
            :rows="activeProjects"
            empty-message="No tienes proyectos activos"
        >
            <template #row="{ row: project }">
                <tr class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
                    <td class="py-4 px-5 text-slate-900 font-black">{{ project.name }}</td>
                    <td class="py-4 px-5 text-slate-600">{{ project.squad }}</td>
                    <td class="py-4 px-5 text-slate-900 font-black">{{ project.budget }}</td>
                    <td class="py-4 px-5">
                        <div class="flex items-center gap-2">
                            <div class="w-20 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: project.progress + '%' }"></div>
                            </div>
                            <span class="text-slate-500 text-xs font-black">{{ project.progress }}%</span>
                        </div>
                    </td>
                    <td class="py-4 px-5 text-slate-600">{{ project.nextMilestone }}</td>
                    <td class="py-4 px-5">
                        <StatusBadge :status="project.priority" type="priority" />
                    </td>
                </tr>
            </template>
        </DataTable>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Proyectos Completados -->
        <ListCard
            title="Proyectos Completados"
            color="green"
            :is-empty="completedProjects.length === 0"
            empty-message="No tienes proyectos completados"
        >
            <CompletedProjectCard 
                v-for="project in completedProjects" 
                :key="project.id"
                :project="project"
            />
        </ListCard>

        <!-- Facturas Recientes -->
        <ListCard
            title="Facturas Recientes"
            color="amber"
            :is-empty="invoices.length === 0"
            empty-message="No tienes facturas recientes"
        >
            <InvoiceCard 
                v-for="invoice in invoices" 
                :key="invoice.id"
                :invoice="invoice"
            />
        </ListCard>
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