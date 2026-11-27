<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    filters: { type: Object, default: () => ({}) },
    routeName: { type: String, required: true },
    placeholder: { type: String, default: 'Buscar...' },
    showComplexity: { type: Boolean, default: true },
    showBudget: { type: Boolean, default: true },
    showReputation: { type: Boolean, default: false },
    showCompletedProjects: { type: Boolean, default: false },
    showMembers: { type: Boolean, default: false },
    showRole: { type: Boolean, default: false },
    showKyc: { type: Boolean, default: false },
    showSpecialty: { type: Boolean, default: false },
    showStatus: { type: Boolean, default: false },
});

const search = ref(props.filters.search || '');
const complexity = ref(props.filters.complexity_score || '');
const budget = ref(props.filters.budget_range || '');
const reputation = ref(props.filters.reputation || '');
const completedProjects = ref(props.filters.completed_projects || '');
const members = ref(props.filters.members || '');
const role_id = ref(props.filters.role_id || '');
const kyc_status = ref(props.filters.kyc_status || '');
const specialty = ref(props.filters.specialty || '');
const status = ref(props.filters.status || '');

let searchTimeout = null;

const applyFilters = () => {
    if (searchTimeout) clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        router.get(
            route(props.routeName),
            {
                search: search.value || undefined,
                complexity_score: complexity.value || undefined,
                budget_range: budget.value || undefined,
                reputation: reputation.value || undefined,
                completed_projects: completedProjects.value || undefined,
                members: members.value || undefined,
                role_id: role_id.value || undefined,
                kyc_status: kyc_status.value || undefined,
                specialty: specialty.value || undefined,
                status: status.value || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true }
        );
    }, 300);
};

const clearFilters = () => {
    search.value = '';
    complexity.value = '';
    budget.value = '';
    reputation.value = '';
    completedProjects.value = '';
    members.value = '';
    role_id.value = '';
    kyc_status.value = '';
    specialty.value = '';
    status.value = '';
    applyFilters();
};

const complexityOptions = [
    { value: '', label: 'Todas las complejidades' },
    { value: '10-25', label: 'Baja (10-25) - CRUD básico, Landing Pages' },
    { value: '26-50', label: 'Media (26-50) - E-commerce, APIs simples' },
    { value: '51-75', label: 'Alta (51-75) - Tiempo real, SaaS' },
    { value: '76-100', label: 'Crítica (76-100) - IA, Blockchain, Bancario' }
];

const budgetOptions = [
    { value: '', label: 'Todos los presupuestos' },
    { value: '0-5000', label: 'Menos de $5,000' },
    { value: '5000-10000', label: '$5,000 - $10,000' },
    { value: '10000-20000', label: '$10,000 - $20,000' },
    { value: '20000-999999999', label: 'Más' }
];

const reputationOptions = [
    { value: '', label: 'Cualquier reputación' },
    { value: '1', label: '1 estrella' },
    { value: '2', label: '2 estrellas' },
    { value: '3', label: '3 estrellas' },
    { value: '4', label: '4 estrellas' },
    { value: '5', label: '5 estrellas' },
];

const completedProjectsOptions = [
    { value: '', label: 'Cualquier cantidad' },
    { value: '1-10', label: '1 - 10 proyectos' },
    { value: '10-50', label: '10 - 50 proyectos' },
    { value: '50-100', label: '50 - 100 proyectos' },
    { value: '100-999999', label: '100+ proyectos' },
];

const membersOptions = [
    { value: '', label: 'Cualquier tamaño' },
    { value: '1-2', label: '1 - 2 miembros' },
    { value: '3-5', label: '3 - 5 miembros' },
];

const roleOptions = [
    { value: '', label: 'Todos los roles' },
    { value: '1', label: 'Administrador' },
    { value: '2', label: 'Cliente' },
    { value: '3', label: 'Developer' },
];

const kycOptions = [
    { value: '', label: 'Todos los estados KYC' },
    { value: 'verified', label: 'Verificado' },
    { value: 'pending', label: 'Pendiente' },
    { value: 'rejected', label: 'Rechazado' },
];

const statusOptions = [ // <-- Añadido
    { value: '', label: 'Todos los estados' },
    { value: 'draft', label: 'Borrador' },
    { value: 'open', label: 'Pendiente' },
    { value: 'matched', label: 'Asignado' },
    { value: 'in_progress', label: 'En Progreso' },
    { value: 'completed', label: 'Completado' },
];

const hasActiveFilters = computed(() =>
    search.value || complexity.value || budget.value ||
    reputation.value || completedProjects.value || members.value ||
    role_id.value || kyc_status.value || specialty.value || status.value
);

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

            <span v-if="reputation" class="inline-flex items-center gap-1 px-2 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                {{ reputation }} ★
                <button @click="reputation = ''; applyFilters()" class="hover:text-amber-900">×</button>
            </span>

            <span v-if="completedProjects" class="inline-flex items-center gap-1 px-2 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold">
                {{ completedProjects }} proyectos
                <button @click="completedProjects = ''; applyFilters()" class="hover:text-indigo-900">×</button>
            </span>

            <span v-if="members" class="inline-flex items-center gap-1 px-2 py-1 bg-cyan-50 text-cyan-700 border border-cyan-200 text-xs font-bold">
                {{ members }} miembros
                <button @click="members = ''; applyFilters()" class="hover:text-cyan-900">×</button>
            </span>

            <span v-if="specialty" class="inline-flex items-center gap-1 px-2 py-1 bg-purple-50 text-purple-700 border border-purple-200 text-xs font-bold">
                Esp: {{ specialty }}
                <button @click="specialty = ''; applyFilters()" class="hover:text-purple-900">×</button>
            </span>

            <span v-if="role_id" class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold">
                Rol: {{ roleOptions.find(o => o.value === role_id)?.label }}
                <button @click="role_id = ''; applyFilters()" class="hover:text-blue-900">×</button>
            </span>

            <span v-if="kyc_status" class="inline-flex items-center gap-1 px-2 py-1 bg-teal-50 text-teal-700 border border-teal-200 text-xs font-bold">
                KYC: {{ kycOptions.find(o => o.value === kyc_status)?.label }}
                <button @click="kyc_status = ''; applyFilters()" class="hover:text-teal-900">×</button>
            </span>

            <span v-if="status" class="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold">
                Estado: {{ statusOptions.find(o => o.value === status)?.label }}
                <button @click="status = ''; applyFilters()" class="hover:text-slate-900">×</button>
            </span>

            <button @click="clearFilters" class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-[#E85D75] transition-colors ml-auto">
                Limpiar todo
            </button>
        </div>

        <div class="flex flex-col md:flex-row gap-3 flex-wrap">
            <div class="flex-1 min-w-[200px]">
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

            <div v-if="showComplexity" class="w-full md:w-56">
                <select v-model="complexity" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in complexityOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showBudget" class="w-full md:w-48">
                <select v-model="budget" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in budgetOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showReputation" class="w-full md:w-48">
                <select v-model="reputation" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in reputationOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showCompletedProjects" class="w-full md:w-48">
                <select v-model="completedProjects" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in completedProjectsOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showMembers" class="w-full md:w-48">
                <select v-model="members" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in membersOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showSpecialty" class="w-full md:w-56">
                <input
                    v-model="specialty"
                    type="text"
                    placeholder="Especialidad (ej. Frontend)"
                    @input="applyFilters"
                    class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm"
                />
            </div>

            <div v-if="showRole" class="w-full md:w-48">
                <select v-model="role_id" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in roleOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showKyc" class="w-full md:w-48">
                <select v-model="kyc_status" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in kycOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>

            <div v-if="showStatus" class="w-full md:w-48">
                <select v-model="status" @change="applyFilters" class="w-full px-4 py-2.5 bg-white border-2 border-slate-200 text-slate-800 focus:outline-none focus:border-[#E85D75] text-sm cursor-pointer">
                    <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                </select>
            </div>
        </div>
    </div>
</template>