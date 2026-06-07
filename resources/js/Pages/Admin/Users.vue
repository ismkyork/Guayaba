<script setup>
import { ref } from 'vue';
// 1. Agregamos usePage a las importaciones
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

// 2. Extraemos el usuario que está logueado actualmente
const page = usePage();
const currentUser = page.props.auth.user;

const props = defineProps({
    users: Array
});

// Helpers visuales
const getRoleDetails = (roleId) => {
    if (roleId === 1) return { name: 'ADMIN', color: 'text-red-500 border-red-500' };
    if (roleId === 2) return { name: 'CLIENTE', color: 'text-blue-500 border-blue-500' };
    if (roleId === 3) return { name: 'DEVELOPER', color: 'text-green-500 border-green-500' };
    return { name: 'DESCONOCIDO', color: 'text-gray-500 border-gray-500' };
};

const getKycDetails = (status) => {
    if (status === 'verified') return { label: 'VERIFICADO', class: 'bg-green-500/10 text-green-500 border-green-500' };
    if (status === 'pending') return { label: 'PENDIENTE', class: 'bg-yellow-500/10 text-yellow-500 border-yellow-500' };
    if (status === 'rejected') return { label: 'RECHAZADO', class: 'bg-red-500/10 text-red-500 border-red-500' };
    return { label: 'NO INICIADO', class: 'bg-gray-800 text-gray-400 border-gray-700' };
};

// ========== LÓGICA DE BORRADO ==========
const deleteUser = (user) => {
    if (confirm(`¿Estás seguro de que deseas eliminar a ${user.name} ${user.last_name}? Esta acción es irreversible.`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};

// ========== LÓGICA DE EDICIÓN (MODAL) ==========
const isEditModalOpen = ref(false);
const editingUserId = ref(null);

const form = useForm({
    name: '',
    last_name: '',
    email: '',
    role_id: '',
    kyc_status: ''
});

const openEditModal = (user) => {
    editingUserId.value = user.id;
    // Llenamos el formulario con los datos actuales
    form.name = user.name;
    form.last_name = user.last_name;
    form.email = user.email;
    form.role_id = user.role_id;
    form.kyc_status = user.kyc_status || 'none';
    
    isEditModalOpen.value = true;
};

const submitEdit = () => {
    form.patch(route('admin.users.update', editingUserId.value), {
        onSuccess: () => {
            isEditModalOpen.value = false;
            form.reset();
        }
    });
};
</script>

<template>
    <Head title="Gestión de Usuarios | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-white font-black text-4xl tracking-tighter">GESTION DE USUARIOS</h1>
            <p class="text-gray-500 font-mono mt-2">ADMINISTRA LOS ACCESOS Y ESTADOS KYC DE LA PLATAFORMA</p>
        </div>
        <button class="px-4 py-2 bg-green-500 text-black font-black hover:bg-green-400 border-2 border-green-500 transition text-sm">
            + NUEVO USUARIO
        </button>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
        <div class="overflow-x-auto p-4">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-700">
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ID</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">USUARIO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">CORREO</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">TIPO DE CUENTA</th>
                        <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ESTADO KYC</th>
                        <th class="text-right py-3 px-4 text-gray-400 font-mono text-xs">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-4 px-4 text-gray-500 font-mono">#{{ user.id }}</td>
                        <td class="py-4 px-4 text-white font-bold">{{ user.name }} {{ user.last_name }}</td>
                        <td class="py-4 px-4 text-gray-400">{{ user.email }}</td>
                        
                        <td class="py-4 px-4">
                            <span :class="['text-xs px-2 py-1 font-mono border', getRoleDetails(user.role_id).color]">
                                {{ getRoleDetails(user.role_id).name }}
                            </span>
                        </td>
                        
                        <td class="py-4 px-4">
                            <span :class="['text-xs px-2 py-1 font-mono border', getKycDetails(user.kyc_status).class]">
                                {{ getKycDetails(user.kyc_status).label }}
                            </span>
                        </td>
                        
                        <td class="py-4 px-4 text-right">
                            <div class="flex justify-end gap-2">
                                <!-- Botón Editar (Siempre habilitado) -->
                                <button @click="openEditModal(user)" class="p-2 border border-gray-600 text-gray-400 hover:text-green-500 hover:border-green-500 transition" title="Editar Usuario">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                
                                <!-- 3. Lógica para el botón Borrar -->
                                <button 
                                    v-if="user.id !== currentUser.id"
                                    @click="deleteUser(user)" 
                                    class="p-2 border border-gray-600 text-gray-400 hover:text-red-500 hover:border-red-500 transition" 
                                    title="Eliminar Usuario"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>

                                <button 
                                    v-else
                                    disabled
                                    class="p-2 border border-gray-800 text-gray-700 cursor-not-allowed bg-gray-900" 
                                    title="No puedes eliminar tu propia cuenta"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>

                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div v-if="users.length === 0" class="text-center py-8 text-gray-500 font-mono">
                NO HAY USUARIOS REGISTRADOS EN LA PLATAFORMA.
            </div>
        </div>
    </div>

    <!-- MODAL DE EDICIÓN BRUTALISTA -->
    <div v-if="isEditModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="bg-gray-950 border-2 border-green-500 w-full max-w-lg shadow-[8px_8px_0px_0px_rgba(16,185,129,1)]">
            <div class="border-b-2 border-green-500 p-4 bg-gray-900 flex justify-between items-center">
                <h3 class="text-white font-black text-xl tracking-tighter">EDITAR USUARIO</h3>
                <button @click="isEditModalOpen = false" class="text-gray-400 hover:text-red-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <form @submit.prevent="submitEdit" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-1">NOMBRE</label>
                        <input v-model="form.name" type="text" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-1">APELLIDO</label>
                        <input v-model="form.last_name" type="text" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-1">CORREO ELECTRÓNICO</label>
                    <input v-model="form.email" type="email" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                    <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-1">TIPO DE CUENTA</label>
                        <select v-model="form.role_id" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                            <option value="1">ADMINISTRADOR</option>
                            <option value="2">CLIENTE</option>
                            <option value="3">DEVELOPER</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-1">ESTADO KYC</label>
                        <select v-model="form.kyc_status" class="w-full bg-gray-900 border-2 border-gray-700 text-white px-3 py-2 focus:outline-none focus:border-green-500 font-mono text-sm" required>
                            <option value="none">NO INICIADO</option>
                            <option value="pending">PENDIENTE</option>
                            <option value="verified">VERIFICADO</option>
                            <option value="rejected">RECHAZADO</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" @click="isEditModalOpen = false" class="flex-1 px-4 py-2 border-2 border-gray-600 text-gray-400 font-black hover:border-gray-400 hover:text-white transition text-sm">
                        CANCELAR
                    </button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 transition text-sm disabled:opacity-50">
                        {{ form.processing ? 'GUARDANDO...' : 'GUARDAR CAMBIOS' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>