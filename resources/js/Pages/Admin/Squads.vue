<script setup>
import { ref } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import DataTable from '@/Components/Dashboards/DataTable.vue';
import ActionButton from '@/Components/ActionButton.vue';
import SquadModal from '@/Components/Dashboards/SquadModal.vue';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const currentUser = page.props.auth.user;
const props = defineProps({ squads: Array, users: Array });

// Helpers
const getStars = (score) => {
    const full = Math.floor(score);
    const half = score - full >= 0.5;
    let stars = '★'.repeat(full);
    if (half) stars += '½';
    stars += '☆'.repeat(5 - full - (half ? 1 : 0));
    return stars;
};

const getLeader = (squad) => squad.leader ? `${squad.leader.name} ${squad.leader.last_name}` : 'SIN LÍDER';

// Estado del modal
const isModalOpen = ref(false);
const isCreating = ref(false);
const editingId = ref(null);
const editingSquad = ref(null);
const modalRef = ref(null);

const headers = ['ID', 'Nombre', 'Líder', 'Correo', 'Especialidad', 'Reputación', 'Miembros', 'Acciones'];

// Acciones
const openModal = (squad = null) => {
    isCreating.value = !squad;
    editingId.value = squad?.id || null;
    editingSquad.value = squad || null;
    isModalOpen.value = true;
    
    setTimeout(() => {
        if (modalRef.value) {
            modalRef.value.syncForm();
        }
    }, 50);
};

const handleSubmit = (form) => {
    const url = isCreating.value 
        ? route('admin.squads.store') 
        : route('admin.squads.update', editingId.value);
    
    const method = isCreating.value ? 'post' : 'patch';
    
    form[method](url, {
        onSuccess: () => {
            isModalOpen.value = false;
            form.reset();
        }
    });
};

const deleteSquad = (squad) => {
    if (confirm(`¿Eliminar "${squad.squad_name}"?`)) {
        router.delete(route('admin.squads.destroy', squad.id));
    }
};
</script>

<template>
    <Head title="Gestión de Squads | Admin" />

    <SectionTitle 
        title="Gestión de Squads" 
        subtitle="Administra los equipos de trabajo y sus miembros"
        actionText="+ Nuevo Squad"
        actionColor="rose"
        @action="openModal()"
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
        title="Squads Registrados"
        :headers="headers"
        :rows="squads"
        empty-message="No hay squads registrados"
    >
        <template #row="{ row: squad }">
            <tr class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all duration-300 hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
                <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ squad.id }}</td>
                <td class="py-4 px-5 text-slate-900 font-black">{{ squad.squad_name }}</td>
                <td class="py-4 px-5 text-slate-900 font-bold">{{ getLeader(squad) }}</td>
                <td class="py-4 px-5 text-slate-600">{{ squad.leader?.email || '-' }}</td>
                <td class="py-4 px-5 text-slate-600">{{ squad.specialty }}</td>
                <td class="py-4 px-5">
                    <span class="text-amber-500 text-sm font-bold">{{ getStars(squad.reputation_score || 0) }}</span>
                    <span class="text-slate-400 text-xs ml-1">({{ squad.reputation_score || 0 }})</span>
                </td>
                <td class="py-4 px-5 text-slate-600 font-bold">{{ squad.members?.length || 0 }}</td>
                <td class="py-4 px-5 text-right">
                    <div class="flex justify-end gap-2">
                        <ActionButton 
                            label=""
                            color="rose"
                            variant="outline"
                            size="sm"
                            icon="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                            @click="openModal(squad)"
                        />
                        <ActionButton 
                            label=""
                            color="rose"
                            variant="outline"
                            size="sm"
                            icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            @click="deleteSquad(squad)"
                        />

                    </div>
                </td>
            </tr>
        </template>
    </DataTable>

    <!-- Modal -->
    <SquadModal
        ref="modalRef"
        :is-open="isModalOpen"
        :is-creating="isCreating"
        :editing-id="editingId"
        :users="users"
        :squad-data="editingSquad"
        @close="isModalOpen = false"
        @submit="handleSubmit"
    />
</template>