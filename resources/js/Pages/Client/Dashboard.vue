<script setup>
import { ref, onMounted } from 'vue';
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

// ========== DATOS ==========
const stats = ref([
    { label: 'PROYECTOS ACTIVOS', value: '4', change: '+2', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'rose' },
    { label: 'COMPLETADOS', value: '3', change: '+1', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', color: 'green' },
    { label: 'PRESUPUESTO INVERTIDO', value: '$45.5K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', color: 'amber' }
]);

const activeProjects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', squad: 'SQUAD ALPHA', budget: '$12,500', progress: 65, nextMilestone: 'FRONTEND - SEMANA 2', priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', squad: 'SQUAD BETA', budget: '$8,200', progress: 40, nextMilestone: 'BACKEND API', priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', squad: 'SQUAD GAMMA', budget: '$15,000', progress: 20, nextMilestone: 'DISEÑO UI/UX', priority: 'ALTA' },
    { id: 4, name: 'PAYMENT GATEWAY', squad: 'SQUAD ZETA', budget: '$9,800', progress: 75, nextMilestone: 'INTEGRACION API', priority: 'CRITICA' }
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
        <ListCard title="Proyectos Completados" color="green" empty-message="No hay proyectos completados">
            <CompletedProjectCard 
                v-for="project in completedProjects" 
                :key="project.id"
                :project="project"
            />
        </ListCard>

        <!-- Facturas Recientes -->
        <ListCard title="Facturas Recientes" color="amber" empty-message="No hay facturas recientes">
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