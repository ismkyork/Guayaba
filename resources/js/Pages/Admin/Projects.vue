<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';
import SearchFilterBar from '@/Components/Dashboards/SearchFilterBar.vue';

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

const props = defineProps({
    allProjects: Object,
    filters: { type: Object, default: () => ({}) }
});

const headers = ['ID', 'Proyecto', 'Cliente', 'Equipo', 'Miembros', 'Presupuesto', 'Estado', 'Progreso', 'Prioridad'];

// Paginación
const pagination = computed(() => ({
    currentPage: props.allProjects.current_page,
    lastPage: props.allProjects.last_page,
    perPage: props.allProjects.per_page,
    total: props.allProjects.total,
}));

const goToPage = (pageNumber) => {
    if (pageNumber < 1 || pageNumber > pagination.value.lastPage) return;
    router.get(route('admin.projects'), {
        page: pageNumber,
        search: props.filters.search,
        budget_range: props.filters.budget_range,
        status: props.filters.status,
        members: props.filters.members,
    }, { preserveState: true, preserveScroll: true });
};

const displayedPages = () => {
    const total = pagination.value.lastPage;
    const current = pagination.value.currentPage;
    
    if (total <= 4) return Array.from({ length: total }, (_, i) => i + 1);
    if (current <= 3) return [1, 2, 3, '...', total];
    if (current >= total - 2) return [1, '...', total - 2, total - 1, total];
    return [1, '...', current - 1, current, current + 1, '...', total];
};
</script>

<template>
    <Head title="Gestión de Proyectos | Admin" />

    <SectionTitle 
        title="Gestión de Proyectos" 
        subtitle="Administra todos los proyectos de la plataforma"
        actionText="+ Nuevo Proyecto"
    />

    <SearchFilterBar
        :filters="filters"
        route-name="admin.projects"
        placeholder="Buscar por proyecto o cliente..."
        :show-complexity="false"
        :show-reputation="false"
        :show-completed-projects="false"
        :show-specialty="false"
        :show-role="false"
        :show-kyc="false"
        :show-budget="true"
        :show-status="true"
        :show-members="true"
    />

    <DataTable 
        title="Proyectos Registrados"
        :headers="headers"
        :rows="allProjects.data"
        empty-message="No hay proyectos registrados que coincidan con la búsqueda"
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

    <!-- Paginación -->
    <div v-if="pagination.lastPage > 1" class="flex justify-center items-center gap-2 mt-8 pb-4">
        <button
            @click="goToPage(pagination.currentPage - 1)"
            :disabled="pagination.currentPage === 1"
            class="px-3 py-2 border-2 border-slate-300 text-slate-600 hover:border-[#E85D75] hover:text-[#E85D75] hover:bg-rose-50 transition-all disabled:opacity-40 disabled:cursor-not-allowed"
            type="button"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <div class="flex gap-1">
            <button
                v-for="page in displayedPages()"
                :key="page"
                @click="typeof page === 'number' ? goToPage(page) : null"
                :disabled="typeof page !== 'number'"
                class="min-w-[36px] h-10 px-2 border-2 font-bold text-sm transition-all"
                :class="[
                    typeof page === 'number' 
                        ? page === pagination.currentPage
                            ? 'border-[#E85D75] bg-[#E85D75] text-white cursor-default'
                            : 'border-slate-300 text-slate-600 hover:border-[#E85D75] hover:text-[#E85D75] hover:bg-rose-50 cursor-pointer'
                        : 'border-transparent text-slate-400 cursor-default'
                ]"
                type="button"
            >
                {{ page }}
            </button>
        </div>

        <button
            @click="goToPage(pagination.currentPage + 1)"
            :disabled="pagination.currentPage === pagination.lastPage"
            class="px-3 py-2 border-2 border-slate-300 text-slate-600 hover:border-[#E85D75] hover:text-[#E85D75] hover:bg-rose-50 transition-all disabled:opacity-40 disabled:cursor-not-allowed"
            type="button"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    <!-- Información de resultados -->
    <div v-if="allProjects.data.length > 0" class="text-center text-sm text-slate-500 font-bold mt-4">
        Mostrando {{ ((pagination.currentPage - 1) * pagination.perPage) + 1 }} - 
        {{ Math.min(pagination.currentPage * pagination.perPage, pagination.total) }} 
        de {{ pagination.total }} proyectos
    </div>
</template>