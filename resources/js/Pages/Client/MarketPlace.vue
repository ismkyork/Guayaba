<script setup>
import { computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import SquadCard from '@/Components/Dashboards/SquadCard.vue';
import SearchFilterBar from '@/Components/Dashboards/SearchFilterBar.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    squads: { type: Object, required: true },
    clientProjects: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    planCapabilities: { type: Object, default: () => ({}) },
});

const pagination = computed(() => ({
    currentPage: props.squads.current_page,
    lastPage: props.squads.last_page,
    perPage: props.squads.per_page,
    total: props.squads.total,
}));

const goToPage = (page) => {
    if (page < 1 || page > pagination.value.lastPage) return;

    router.get(
        route('client.marketplace'),
        {
            page: page,
            search: props.filters.search,
            reputation: props.filters.reputation,
            completed_projects: props.filters.completed_projects,
            members: props.filters.members,
        },
        { preserveState: true, preserveScroll: true }
    );
};

const displayedPages = () => {
    const total = pagination.value.lastPage;
    const current = pagination.value.currentPage;
    const delta = 2;
    const range = [];
    const rangeWithDots = [];
    let l;

    for (let i = 1; i <= total; i++) {
        if (i === 1 || i === total || (i >= current - delta && i <= current + delta)) {
            range.push(i);
        }
    }

    range.forEach((i) => {
        if (l) {
            if (i - l === 2) {
                rangeWithDots.push(l + 1);
            } else if (i - l !== 1) {
                rangeWithDots.push('...');
            }
        }
        rangeWithDots.push(i);
        l = i;
    });

    return rangeWithDots;
};
</script>

<template>
    <Head title="Marketplace | Cliente" />

    <SectionTitle
        title="Marketplace de Squads"
        subtitle="Encuentra el equipo perfecto para tu proyecto"
    />

    <SearchFilterBar
        :filters="filters"
        route-name="client.marketplace"
        placeholder="Buscar squad por nombre o descripción..."
        :show-complexity="false"
        :show-budget="false"
        :show-reputation="true"
        :show-completed-projects="true"
        :show-members="true"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <SquadCard
            v-for="squad in squads.data"
            :key="squad.id"
            :squad="squad"
            :projects="clientProjects"
        />
    </div>

    <div v-if="squads.data.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-2 border-dashed border-slate-300 mt-8">
        No hay squads disponibles en este momento.
    </div>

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

    <div v-if="squads.data.length > 0" class="text-center text-sm text-slate-500 font-bold mt-4">
        Mostrando {{ ((pagination.currentPage - 1) * pagination.perPage) + 1 }} -
        {{ Math.min(pagination.currentPage * pagination.perPage, pagination.total) }}
        de {{ pagination.total }} squads
    </div>
</template>