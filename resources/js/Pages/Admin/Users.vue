<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';
import ActionButton from '@/Components/ActionButton.vue';
import UserModal from '@/Components/Dashboards/UserModal.vue';
import SearchFilterBar from '@/Components/Dashboards/SearchFilterBar.vue';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const currentUser = page.props.auth.user;

const props = defineProps({ 
    users: Object,
    filters: { type: Object, default: () => ({}) }
});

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

// Helpers
const roleMap = {
    1: { name: 'ADMIN', color: 'border-rose-400 text-rose-600 bg-rose-50/60' },
    2: { name: 'CLIENTE', color: 'border-emerald-400 text-emerald-600 bg-emerald-50/60' },
    3: { name: 'DEVELOPER', color: 'border-violet-400 text-violet-600 bg-violet-50/60' }
};

const kycMap = {
    verified: { label: 'VERIFICADO', color: 'border-emerald-400 text-emerald-600 bg-emerald-50/60' },
    pending: { label: 'PENDIENTE', color: 'border-amber-400 text-amber-600 bg-amber-50/60' },
    rejected: { label: 'RECHAZADO', color: 'border-rose-400 text-rose-600 bg-rose-50/60' }
};

const getRole = (id) => roleMap[id] || { name: 'DESCONOCIDO', color: 'border-slate-400 text-slate-500 bg-slate-50/60' };
const getKyc = (status) => kycMap[status] || { label: 'NO INICIADO', color: 'border-slate-400 text-slate-500 bg-slate-50/60' };

// Paginación
const pagination = computed(() => ({
    currentPage: props.users.current_page,
    lastPage: props.users.last_page,
    perPage: props.users.per_page,
    total: props.users.total,
}));

const goToPage = (pageNumber) => {
    if (pageNumber < 1 || pageNumber > pagination.value.lastPage) return;
    router.get(route('admin.users'), {
        page: pageNumber,
        search: props.filters.search,
        role_id: props.filters.role_id,
        kyc_status: props.filters.kyc_status,
    }, { preserveState: true, preserveScroll: true });
};

// Lógica de páginas limitada: 1, 2, 3... Última
const displayedPages = () => {
    const total = pagination.value.lastPage;
    const current = pagination.value.currentPage;
    
    // Si hay 4 páginas o menos, mostramos todas
    if (total <= 4) {
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    
    // Si estamos en las primeras 3, mostramos 1, 2, 3, ... y la última
    if (current <= 3) {
        return [1, 2, 3, '...', total];
    }
    
    // Si estamos cerca del final, mostramos la primera, ..., las últimas 3
    if (current >= total - 2) {
        return [1, '...', total - 2, total - 1, total];
    }
    
    // Si estamos en el medio, mostramos la primera, ..., actual, ... y la última
    return [1, '...', current - 1, current, current + 1, '...', total];
};

// Estado del modal
const isModalOpen = ref(false);
const editingId = ref(null);
const editingUser = ref(null);
const modalRef = ref(null);

const headers = ['ID', 'Usuario', 'Correo', 'Tipo', 'KYC', 'Acciones'];

// Acciones
const openModal = (user = null) => {
    editingId.value = user?.id || null;
    editingUser.value = user || null;
    isModalOpen.value = true;
    
    setTimeout(() => {
        if (modalRef.value) {
            modalRef.value.syncForm();
        }
    }, 50);
};

const handleSubmit = (form) => {
    const url = editingId.value 
        ? route('admin.users.update', editingId.value) 
        : route('admin.users.store'); 
    
    const method = editingId.value ? 'patch' : 'post';

    form[method](url, {
        onSuccess: () => {
            isModalOpen.value = false;
            form.reset();
        }
    });
};

const deleteUser = (user) => {
    if (confirm(`¿Eliminar a ${user.name} ${user.last_name}?`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};
</script>

<template>
    <Head title="Gestión de Usuarios | Admin" />

    <SectionTitle 
        title="Gestión de Usuarios" 
        subtitle="Administra los accesos y estados KYC de la plataforma"
        actionText="+ Nuevo Usuario"
        actionColor="rose"
        @action="openModal()"
    />

    <SearchFilterBar
        :filters="filters"
        route-name="admin.users"
        placeholder="Buscar por nombre, apellido o correo..."
        :show-complexity="false"
        :show-budget="false"
        :show-reputation="false"
        :show-completed-projects="false"
        :show-members="false"
        :show-role="true"
        :show-kyc="true"
    />

    <div v-if="page.props.errors.error" class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded-r-lg shadow-sm flex items-center justify-between" role="alert">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span class="font-bold text-sm">{{ page.props.errors.error }}</span>
        </div>
        <button @click="page.props.errors.error = null" class="text-rose-400 hover:text-rose-600 font-bold text-lg">&times;</button>
    </div>

    <DataTable 
        title="Usuarios Registrados"
        :headers="headers"
        :rows="users.data"
        empty-message="No hay usuarios registrados que coincidan con los filtros"
    >
        <template #row="{ row: user }">
            <tr
                :id="`row-${user.id}`"
                :class="highlightedId === user.id 
                    ? 'bg-amber-100/80 ring-2 ring-amber-400 transition-all duration-1000' 
                    : 'border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]'">
                <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ user.id }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ user.name }} {{ user.last_name }}</td>
                <td class="py-4 px-5 text-slate-600">{{ user.email }}</td>
                <td class="py-4 px-5">
                    <StatusBadge :status="getRole(user.role_id).name" />
                </td>
                <td class="py-4 px-5">
                    <StatusBadge :status="getKyc(user.kyc_status).label" />
                </td>
                <td class="py-4 px-5 text-right">
                    <div class="flex justify-end gap-2">
                        <ActionButton 
                            label=""
                            color="rose"
                            variant="outline"
                            size="sm"
                            icon="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                            @click="openModal(user)"
                        />
                        <ActionButton 
                            v-if="user.id !== currentUser.id"
                            label=""
                            color="rose"
                            variant="outline"
                            size="sm"
                            icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            @click="deleteUser(user)"
                        />
                        <ActionButton 
                            v-else
                            label=""
                            color="rose"
                            variant="outline"
                            size="sm"
                            icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            disabled
                        />
                    </div>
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
    <div v-if="users.data.length > 0" class="text-center text-sm text-slate-500 font-bold mt-4">
        Mostrando {{ ((pagination.currentPage - 1) * pagination.perPage) + 1 }} - 
        {{ Math.min(pagination.currentPage * pagination.perPage, pagination.total) }} 
        de {{ pagination.total }} usuarios
    </div>

    <!-- Modal -->
    <UserModal
        ref="modalRef"
        :is-open="isModalOpen"
        :user-data="editingUser"
        @close="isModalOpen = false"
        @submit="handleSubmit"
    />
</template>