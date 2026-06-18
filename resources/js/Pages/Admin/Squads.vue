<script setup>
import { ref } from 'vue';
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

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

const form = useForm({
    squad_name: '',
    specialty: '',
    reputation_score: 0,
    leader_user_id: '',
    members: [],
});

// Acciones
const openModal = (squad = null) => {
    isCreating.value = !squad;
    editingId.value = squad?.id || null;
    
    if (squad) {
        form.squad_name = squad.squad_name;
        form.specialty = squad.specialty;
        form.reputation_score = squad.reputation_score ?? 0;
        form.leader_user_id = squad.leader_user_id;
        form.members = squad.members.map(m => m.id);
    } else {
        form.reset();
        form.members = [];
    }
    isModalOpen.value = true;
};

const submit = () => {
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

    <!-- Título -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">Gestión de Squads</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Administra los equipos de trabajo y sus miembros</p>
        </div>
        <button @click="openModal()" class="px-4 py-2 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition-all duration-300 shadow-lg shadow-[#E85D75]/25 text-sm uppercase tracking-wider">
            + Nuevo Squad
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-black text-xl tracking-tighter uppercase">Squads Registrados</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-300 bg-slate-50">
                        <th class="text-left py-3 px-5 text-slate-600 text-xs font-black uppercase tracking-wider" v-for="col in ['ID','Nombre','Líder','Correo','Especialidad','Reputación','Miembros','Acciones']" :key="col">
                            {{ col }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="squad in squads" :key="squad.id" 
                        class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition-all hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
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
                                <button @click="openModal(squad)" class="p-2 border-2 border-slate-300 text-slate-500 hover:border-[#E85D75] hover:bg-rose-50 hover:text-[#E85D75] transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <button @click="deleteSquad(squad)" class="p-2 border-2 border-slate-300 text-slate-500 hover:border-rose-500 hover:bg-rose-50 hover:text-rose-600 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="squads.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-t-2 border-slate-200 p-4">
                No hay squads registrados
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white border-2 border-slate-300 w-full max-w-2xl">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">{{ isCreating ? 'Crear Squad' : 'Editar Squad' }}</h3>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-rose-400 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form @submit.prevent="submit" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                        <input v-model="form.squad_name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Especialidad</label>
                        <input v-model="form.specialty" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Reputación (0-5)</label>
                        <input v-model.number="form.reputation_score" type="number" step="0.1" min="0" max="5" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Líder</label>
                        <select v-model="form.leader_user_id" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="" disabled>Selecciona</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} {{ user.last_name }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Miembros</label>
                    <div class="max-h-40 overflow-y-auto border-2 border-slate-200 bg-slate-50 p-2 space-y-2">
                        <div v-for="user in users" :key="user.id" class="flex items-center gap-2">
                            <input type="checkbox" :value="user.id" v-model="form.members" class="w-4 h-4 border-2 border-slate-300 focus:ring-0">
                            <label class="text-slate-700 text-sm">{{ user.name }} {{ user.last_name }}</label>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="isModalOpen = false" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider">Cancelar</button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50">
                        {{ form.processing ? 'Guardando...' : (isCreating ? 'Crear' : 'Guardar') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>