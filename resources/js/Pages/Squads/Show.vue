<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    squad: Object,
    members: Array,
    pendingInvitations: Array
});

// Formulario para invitar nuevos miembros
const form = useForm({
    squad_id: props.squad.id,
    email: '',
});

const sendInvitation = () => {
    form.post(route('squads.join'), {
        preserveScroll: true,
        onSuccess: () => form.reset('email'),
    });
};
</script>

<template>
    <Head :title="'Administrar ' + squad.squad_name" />

    <AuthenticatedLayout>
        <div class="py-10 bg-[#0b0e14] min-h-screen text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
               <div class="mb-8 flex flex-col items-start">
                    <Link 
                        :href="route('squads.index')" 
                        class="inline-flex items-center text-gray-400 hover:text-red-500 transition-colors text-sm font-bold mb-4 bg-[#181a20] px-4 py-2 rounded-lg border border-gray-800 hover:border-red-500/50"
                    >
                        <span class="mr-2 text-lg">&larr;</span> Volver a Mis Equipos
                    </Link>
                    
                    <div>
                        <h1 class="text-3xl font-bold text-white">{{ squad.squad_name }}</h1>
                        <p class="text-gray-400 text-sm mt-1">Panel de administración del equipo.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-1 space-y-6">
                        
                        <div class="bg-[#181a20] border border-gray-800 rounded-xl p-6">
                            <h2 class="text-lg font-bold text-white mb-4">Invitar Miembro</h2>
                            <form @submit.prevent="sendInvitation">
                                <label class="block text-sm font-medium text-gray-400 mb-2">Correo electrónico</label>
                                <input 
                                    v-model="form.email" 
                                    type="email" 
                                    placeholder="correo@ejemplo.com"
                                    class="w-full bg-[#0b0e14] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-red-500 mb-2"
                                    required
                                >
                                <p v-if="form.errors.email" class="text-red-500 text-xs mb-4">{{ form.errors.email }}</p>
                                
                                <button 
                                    type="submit" 
                                    :disabled="form.processing"
                                    class="w-full bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white font-bold py-2.5 rounded-lg transition-colors text-sm"
                                >
                                    {{ form.processing ? 'Enviando...' : 'Enviar Invitación' }}
                                </button>
                            </form>
                        </div>

                        <div class="bg-[#181a20] border border-gray-800 rounded-xl p-6">
                            <h2 class="text-lg font-bold text-white mb-4">Invitaciones Pendientes</h2>
                            <ul v-if="pendingInvitations.length > 0" class="space-y-3">
                                <li v-for="invitation in pendingInvitations" :key="invitation.email" class="flex justify-between items-center bg-[#0b0e14] p-3 rounded-lg border border-gray-800">
                                    <span class="text-sm text-gray-300 truncate">{{ invitation.email }}</span>
                                    <span class="text-yellow-500 text-xs font-bold">Pendiente</span>
                                </li>
                            </ul>
                            <p v-else class="text-sm text-gray-500 text-center py-4">No hay invitaciones enviadas.</p>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-[#181a20] border border-gray-800 rounded-xl p-6 h-full">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-lg font-bold text-white">Miembros Activos</h2>
                                <span class="bg-gray-800 text-white px-3 py-1 rounded-full text-xs font-bold border border-gray-700">
                                    Total: {{ members.length + 1 }}
                                </span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-gray-400">
                                    <thead class="text-xs text-gray-500 uppercase bg-[#0b0e14] border-b border-gray-800">
                                        <tr>
                                            <th class="px-4 py-3 rounded-tl-lg">Nombre</th>
                                            <th class="px-4 py-3">Correo</th>
                                            <th class="px-4 py-3 text-right rounded-tr-lg">Rol</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-gray-800 bg-[#181a20]">
                                            <td class="px-4 py-4 font-medium text-white flex items-center">
                                                <span class="text-yellow-500 mr-2">👑</span> Tú
                                            </td>
                                            <td class="px-4 py-4">{{ $page.props.auth.user.email }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <span class="bg-red-900/30 text-red-500 text-[10px] font-bold px-2 py-1 rounded border border-red-800/50 uppercase">Líder</span>
                                            </td>
                                        </tr>
                                        <tr v-for="member in members" :key="member.email" class="border-b border-gray-800 hover:bg-[#0b0e14]/50 transition-colors">
                                            <td class="px-4 py-4 font-medium text-white">{{ member.name }} {{ member.last_name }}</td>
                                            <td class="px-4 py-4">{{ member.email }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <span class="bg-gray-800 text-gray-400 text-[10px] font-bold px-2 py-1 rounded border border-gray-700 uppercase">Miembro</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div v-if="members.length === 0" class="text-center py-8 text-gray-500 text-sm">
                                    El equipo aún no tiene miembros. Utiliza el formulario para invitar a otros usuarios.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>