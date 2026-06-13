<script setup>
import { ref } from 'vue';
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const currentUser = page.props.auth.user;

const props = defineProps({
    squads: Array,
    users: Array,
});

// Helper para mostrar reputación con estrellas (opcional)
const getReputationStars = (score) => {
    const fullStars = Math.floor(score);
    const hasHalf = score - fullStars >= 0.5;
    let stars = '★'.repeat(fullStars);
    if (hasHalf) stars += '½';
    stars += '☆'.repeat(5 - fullStars - (hasHalf ? 1 : 0));
    return stars;
};

// ========== LÓGICA DE BORRADO ==========
const deleteSquad = (squad) => {
    if (confirm(`¿Eliminar el squad "${squad.squad_name}"? Esta acción es irreversible.`)) {
        router.delete(route('admin.squads.destroy', squad.id));
    }
};

// ========== MODAL DE EDICIÓN / CREACIÓN ==========
const isModalOpen = ref(false);
const editingSquadId = ref(null);
const isCreating = ref(false);

const form = useForm({
    squad_name: '',
    specialty: '',
    reputation_score: 0,
    leader_user_id: '',
    members: [], // array de IDs
});

// Abrir modal para editar
const openEditModal = (squad) => {
    isCreating.value = false;
    editingSquadId.value = squad.id;
    form.squad_name = squad.squad_name;
    form.specialty = squad.specialty;
    form.reputation_score = squad.reputation_score ?? 0;
    form.leader_user_id = squad.leader_user_id;
    form.members = squad.members.map(m => m.id);
    isModalOpen.value = true;
};

// Abrir modal para crear nuevo squad
const openCreateModal = () => {
    isCreating.value = true;
    editingSquadId.value = null;
    form.reset();
    form.members = [];
    isModalOpen.value = true;
};

const submitForm = () => {
    if (isCreating.value) {
        form.post(route('admin.squads.store'), {
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    } else {
        form.patch(route('admin.squads.update', editingSquadId.value), {
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    }
};

// Helper para nombre completo del líder
const getLeaderName = (squad) => {
    return squad.leader ? `${squad.leader.name} ${squad.leader.last_name}` : 'SIN LÍDER';
};

// Helper para mostrar cantidad de miembros
const getMembersCount = (squad) => {
    return squad.members?.length || 0;
};
</script>

<template>
    <Head title="Gestión de Squads | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-white font-black text-4xl tracking-tighter">GESTION DE SQUADS</h1>
            <p class="text-gray-500 font-mono mt-2">ADMINISTRA LOS EQUIPOS DE TRABAJO (SQUADS) Y SUS MIEMBROS</p>
        </div>
        <button @click="openCreateModal" class="px-4 py-2 bg-green-500 text-black font-black hover:bg-green-400 border-2 border-green-500 transition text-sm">
            + NUEVO SQUAD
        </button>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
        <div class="overflow-x-auto p-4">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-700">
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ID</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">NOMBRE DEL SQUAD</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">LÍDER</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">CORREO DEL LÍDER</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ESPECIALIDAD</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">REPUTACIÓN</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">MIEMBROS</th>
                        <th class="text-right py-3 px-4 text-gray-400 font-mono text-xs">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="squad in squads" :key="squad.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-4 px-4 text-gray-500 font-mono">#{{ squad.id }}</td>
                        <td class="py-4 px-4 text-white font-bold">{{ squad.squad_name }}</td>
                        <td class="py-4 px-4 text-white">{{ getLeaderName(squad) }}</td>
                        <td class="py-4 px-4 text-gray-400">{{ squad.leader?.email || '-' }}</td>
                        <td class="py-4 px-4 text-gray-400">{{ squad.specialty }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <span class="text-yellow-400 text-sm">{{ getReputationStars(squad.reputation_score || 0) }}</span>
                                <span class="text-gray-400 text-xs">({{ squad.reputation_score || 0 }})</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-400">
                            {{ getMembersCount(squad) }} miembros
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex justify-end gap-2">
                                <!-- Botón Editar -->
                                <button @click="openEditModal(squad)" class="p-2 border border-gray-600 text-gray-400 hover:text-green-500 hover:border-green-500 transition" title="Editar Squad">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <!-- Botón Eliminar -->
                                <button @click="deleteSquad(squad)" class="p-2 border border-gray-600 text-gray-400 hover:text-red-500 hover:border-red-500 transition" title="Eliminar Squad">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div v-if="squads.length === 0" class="text-center py-8 text-gray-500 font-mono">
                NO HAY SQUADS REGISTRADOS EN LA PLATAFORMA.
            </div>
        </div>
    </div>

    <!-- MODAL BRUTALISTA (CREAR / EDITAR) -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm overflow-y-auto">
        <div class="bg-gray-950 border-2 border-green-500 w-full max-w-2xl shadow-[8px_8px_0px_0px_rgba(16,185,129,1)]">
            <div class="border-b-2 border-green-500 p-4 bg-gray-900 flex justify-between items-center">
                <h3 class="text-white font-black text-xl tracking-tighter">
                    {{ isCreating ? 'CREAR NUEVO SQUAD' : 'EDITAR SQUAD' }}
                </h3>
                <button @click="isModalOpen = false" class="text-gray-400 hover:text-red-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form @submit.prevent="submitForm" class="p-6 space-y-4">
                <!-- Nombre del Squad -->
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-1">NOMBRE DEL SQUAD</label>
                    <input v-model="form.squad_name" type="text" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                    <div v-if="form.errors.squad_name" class="text-red-500 text-xs mt-1">{{ form.errors.squad_name }}</div>
                </div>

                <!-- Especialidad -->
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-1">ESPECIALIDAD</label>
                    <input v-model="form.specialty" type="text" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                </div>

                <!-- Reputación -->
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-1">REPUTACIÓN (0 - 5)</label>
                    <input v-model.number="form.reputation_score" type="number" step="0.1" min="0" max="5" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                </div>

                <!-- Líder del Squad (Dropdown) -->
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-1">LÍDER DEL SQUAD</label>
                    <select v-model="form.leader_user_id" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                        <option value="" disabled>Selecciona un líder</option>
                        <option v-for="user in users" :key="user.id" :value="user.id">
                            {{ user.name }} {{ user.last_name }} ({{ user.email }})
                        </option>
                    </select>
                    <div v-if="form.errors.leader_user_id" class="text-red-500 text-xs mt-1">{{ form.errors.leader_user_id }}</div>
                </div>

                <!-- Miembros del Squad (Multiselect con checkboxes) -->
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2">MIEMBROS DEL SQUAD</label>
                    <div class="max-h-40 overflow-y-auto border-2 border-gray-700 bg-gray-900 p-2 space-y-2">
                        <div v-for="user in users" :key="user.id" class="flex items-center gap-2">
                            <input type="checkbox" :value="user.id" v-model="form.members" class="w-4 h-4 border-2 border-gray-600 bg-transparent checked:bg-green-500">
                            <label class="text-gray-300 text-sm font-mono">{{ user.name }} {{ user.last_name }} ({{ user.email }})</label>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs mt-1">Selecciona a los miembros que pertenecen a este squad.</p>
                    <div v-if="form.errors.members" class="text-red-500 text-xs mt-1">{{ form.errors.members }}</div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" @click="isModalOpen = false" class="flex-1 px-4 py-2 border-2 border-gray-600 text-gray-400 font-black hover:border-gray-400 hover:text-white transition text-sm">
                        CANCELAR
                    </button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 transition text-sm disabled:opacity-50">
                        {{ form.processing ? 'GUARDANDO...' : (isCreating ? 'CREAR SQUAD' : 'GUARDAR CAMBIOS') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>