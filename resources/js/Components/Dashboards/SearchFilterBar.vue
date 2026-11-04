<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    filters: {
        type: Object,
        default: () => ({})
    },
    routeName: {
        type: String,
        required: true
    },
    placeholder: {
        type: String,
        default: 'Buscar proyectos...'
    },
    showComplexity: {
        type: Boolean,
        default: true
    },
    showBudget: {
        type: Boolean,
        default: true
    }
});

const search = ref(props.filters.search || '');
const complexity = ref(props.filters.complexity_score || '');
const budget = ref(props.filters.budget_range || '');

let searchTimeout = null;

const applyFilters = () => {
    if (searchTimeout) clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        router.get(
            route(props.routeName),
            {
                search: search.value || undefined,
                complexity_score: complexity.value || undefined,
                budget_range: budget.value || undefined
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    }, 300);
};

const clearFilters = () => {
    search.value = '';
    complexity.value = '';
    budget.value = '';
    applyFilters();
};

// Opciones de complejidad (rangos)
const complexityOptions = [
    { value: '', label: 'Todas las complejidades' },
    { value: '10-25', label: 'Baja (10-25) - CRUD básico, Landing Pages' },
    { value: '26-50', label: 'Media (26-50) - E-commerce, APIs simples' },
    { value: '51-75', label: 'Alta (51-75) - Tiempo real, SaaS' },
    { value: '76-100', label: 'Crítica (76-100) - IA, Blockchain, Bancario' }
];

// Opciones de presupuesto (deben coincidir con los valores guardados en BDD)
const budgetOptions = [
    { value: '',                  label: 'Todos los presupuestos' },
    { value: '0-5000',            label: 'Menos de $5,000' },
    { value: '5000-10000',        label: '$5,000 - $10000' },
    { value: '10000-20000',       label: '$10,000 - $20000' },
    { value: '20000-999999999',   label: '$20,000 o más' }
];

const hasActiveFilters = computed(() => {
    return search.value || complexity.value || budget.value;
});

const getComplexityLabel = (value) => {
    const found = complexityOptions.find(opt => opt.value === value);
    return found ? found.label : '';
};

const getComplexityBadgeClass = (value) => {
    const map = {
        '10-25': 'bg-emerald-50 text-emerald-700 border-emerald-200',
        '26-50': 'bg-amber-50 text-amber-700 border-amber-200',
        '51-75': 'bg-orange-50 text-orange-700 border-orange-200',
        '76-100': 'bg-rose-50 text-rose-700 border-rose-200'
    };
    return map[value] || 'bg-slate-50 text-slate-700 border-slate-200';
};
</script>

<template>
    <div class="bg-white border-2 border-slate-300 p-4 shadow-lg mb-8">
        <!-- Filtros activos -->
        <div v-if="hasActiveFilters" class="flex flex-wrap gap-2 mb-3 pb-3 border-b-2 border-slate-100">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-1">Filtros activos:</span>
            <span v-if="search" class="inline-flex items-center gap-1 px-2 py-1 bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                {{ search }}
                <button @click="search = ''; applyFilters()" class="hover:text-rose-900">×</button>
            </span>
            <span v-if="complexity" :class="['inline-flex items-center gap-1 px-2 py-1 border text-xs font-bold', getComplexityBadgeClass(complexity)]">
                {{ getComplexityLabel(complexity) }}
                <button @click="complexity = ''; applyFilters()" class="hover:text-slate-900">×</button>
            </span>
            <span v-if="budget" class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                {{ budget }}
                <button @click="budget = ''; applyFilters()" class="hover:text-emerald-900">×</button>
            </span>
            <button 
                @click="clearFilters"
                class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-[#E85D75] transition-colors ml-auto"
            >
                Limpiar todo
            </button>
        </div>

        <div class="flex flex-col md:flex-row gap-3">
            <!-- Búsqueda -->
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input 
                        v-model="search"
                        type="text"
                        :placeholder="placeholder"
                        @input="applyFilters"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] transition-colors text-sm"
                    />
                </div>
            </div>

            <!-- Complejidad -->
            <div v-if="showComplexity" class="w-full md:w-56">
                <select 
                    v-model="complexity"
                    @change="applyFilters"
                    class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] transition-colors text-sm appearance-none cursor-pointer"
                >
                    <option v-for="opt in complexityOptions" :key="opt.value" :value="opt.value">
                        {{ opt.label }}
                    </option>
                </select>
            </div>

            <!-- Presupuesto -->
            <div v-if="showBudget" class="w-full md:w-48">
                <select 
                    v-model="budget"
                    @change="applyFilters"
                    class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] transition-colors text-sm appearance-none cursor-pointer"
                >
                    <option v-for="opt in budgetOptions" :key="opt.value" :value="opt.value">
                        {{ opt.label }}
                    </option>
                </select>
            </div>
        </div>
    </div>
</template>