<script setup>
import { ref } from 'vue';
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const currentUser = page.props.auth.user;
const props = defineProps({ users: Array });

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

// Modal
const isModalOpen = ref(false);
const editingId = ref(null);
const form = useForm({ name: '', last_name: '', email: '', role_id: '', kyc_status: '' });

const openModal = (user = null) => {
    editingId.value = user?.id || null;
    if (user) {
        form.name = user.name;
        form.last_name = user.last_name;
        form.email = user.email;
        form.role_id = user.role_id;
        form.kyc_status = user.kyc_status || 'none';
    } else {
        form.reset();
    }
    isModalOpen.value = true;
};

const submit = () => {
    form.patch(route('admin.users.update', editingId.value), {
        onSuccess: () => { isModalOpen.value = false; form.reset(); }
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

    <!-- Título -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">Gestión de Usuarios</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Administra los accesos y estados KYC de la plataforma</p>
        </div>
        <button @click="openModal()" class="px-4 py-2 bg-[#E85D75] text-white font-black border-2 border-[#E85D75] hover:bg-[#D94F6A] transition shadow-lg shadow-[#E85D75]/25 text-sm uppercase tracking-wider">
            + Nuevo Usuario
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-black text-xl tracking-tighter uppercase">Usuarios Registrados</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-300 bg-slate-50">
                        <th v-for="col in ['ID','Usuario','Correo','Tipo','KYC','Acciones']" :key="col" 
                            class="text-left py-3 px-5 text-slate-600 text-xs font-black uppercase tracking-wider"
                            :class="col === 'Acciones' ? 'text-right' : ''">
                            {{ col }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id" 
                        class="border-b-2 border-slate-200 hover:bg-rose-50/30 transition hover:shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]">
                        <td class="py-4 px-5 text-slate-500 font-mono text-sm">#{{ user.id }}</td>
                        <td class="py-4 px-5 text-slate-900 font-black">{{ user.name }} {{ user.last_name }}</td>
                        <td class="py-4 px-5 text-slate-600">{{ user.email }}</td>
                        <td class="py-4 px-5">
                            <span :class="['text-[10px] px-2 py-1 font-black uppercase tracking-wider border-2', getRole(user.role_id).color]">
                                {{ getRole(user.role_id).name }}
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <span :class="['text-[10px] px-2 py-1 font-black uppercase tracking-wider border-2', getKyc(user.kyc_status).color]">
                                {{ getKyc(user.kyc_status).label }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="flex justify-end gap-2">
                                <button @click="openModal(user)" class="p-2 border-2 border-slate-300 text-slate-500 hover:border-[#E85D75] hover:bg-rose-50 hover:text-[#E85D75] transition" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <button v-if="user.id !== currentUser.id" @click="deleteUser(user)" 
                                    class="p-2 border-2 border-slate-300 text-slate-500 hover:border-rose-500 hover:bg-rose-50 hover:text-rose-600 transition" title="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                <button v-else disabled class="p-2 border-2 border-slate-200 text-slate-400 cursor-not-allowed bg-slate-50" title="No puedes eliminarte">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="users.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-t-2 border-slate-200 p-4">
                No hay usuarios registrados
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm">
        <div class="bg-white border-2 border-slate-300 w-full max-w-lg">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">Editar Usuario</h3>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-rose-400 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form @submit.prevent="submit" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre</label>
                        <input v-model="form.name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Apellido</label>
                        <input v-model="form.last_name" type="text" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Correo</label>
                    <input v-model="form.email" type="email" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                    <div v-if="form.errors.email" class="text-rose-500 text-xs mt-1 font-bold">{{ form.errors.email }}</div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tipo</label>
                        <select v-model="form.role_id" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="1">ADMINISTRADOR</option>
                            <option value="2">CLIENTE</option>
                            <option value="3">DEVELOPER</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">KYC</label>
                        <select v-model="form.kyc_status" class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:border-[#E85D75] text-sm" required>
                            <option value="none">NO INICIADO</option>
                            <option value="pending">PENDIENTE</option>
                            <option value="verified">VERIFICADO</option>
                            <option value="rejected">RECHAZADO</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="isModalOpen = false" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider">Cancelar</button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50">
                        {{ form.processing ? 'Guardando...' : 'Guardar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>