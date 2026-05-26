<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// Definimos las propiedades para recibir los datos directos desde Laravel
defineProps({
    managedSquads: {
        type: Array,
        required: true
    },
    memberSquads: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <Head title="Mis Equipos" />

    <AuthenticatedLayout>
        <div class="py-10 bg-[#0b0e14] min-h-screen text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Mis Equipos (Squads)</h1>
                        <p class="text-gray-400 text-sm">Gestiona tus propios equipos o revisa en los que colaboras.</p>
                    </div>
                    
                    <Link 
                        :href="route('squads.create')" 
                        class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-5 rounded-lg transition-colors text-sm"
                    >
                        <i class="fa-solid fa-plus mr-2"></i> Crear Nuevo Squad
                    </Link>
                </div>

                <div class="mb-12">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <span class="text-yellow-500 mr-2 text-xl">👑</span> Equipos que Administro
                    </h2>

                    <div v-if="managedSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div 
                            v-for="squad in managedSquads" 
                            :key="squad.id" 
                            class="bg-[#181a20] border border-red-900/50 rounded-xl p-5 hover:border-red-600 transition-colors flex flex-col justify-between"
                        >
                            <div>
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-white">{{ squad.squad_name }}</h3>
                                    <span class="bg-red-900/30 text-red-500 text-[10px] font-bold px-2 py-1 rounded border border-red-800/50 uppercase tracking-wider">
                                        Líder
                                    </span>
                                </div>

                                <div class="space-y-3 text-sm mb-6">
                                    <div class="flex justify-between items-center border-b border-gray-800 pb-2">
                                        <span class="text-gray-400">Estatus:</span>
                                        <span class="text-green-400 flex items-center">
                                            <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span> {{ squad.status }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center border-b border-gray-800 pb-2">
                                        <span class="text-gray-400">Miembros:</span>
                                        <span class="text-white font-medium">{{ squad.members_count }} / {{ squad.max_members }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-1">
                                        <span class="text-gray-400">Dinero por cobrar:</span>
                                        <span class="text-green-400 font-bold tracking-wide">${{ squad.pending_money }}</span>
                                    </div>
                                </div>
                              </div>

                                <div class="flex gap-3 mt-auto">
                                    <Link 
                                    :href="route('squads.show', squad.id)" 
                                    class="flex-1 text-center bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-lg transition-colors text-xs px-2"
                                >
                                    Administrar
                                </Link>
                                    <button class="flex-1 bg-transparent border border-gray-600 hover:border-gray-400 text-gray-300 font-bold py-2.5 rounded-lg transition-colors text-xs px-2">
                                        Solicitudes ({{ squad.pending_requests }})
                                    </button>
                            </div>
                        </div>
                    </div>

                    <div v-else class="bg-[#181a20] border border-dashed border-gray-700 rounded-xl p-8 text-center">
                        <p class="text-gray-500 mb-4">Aún no administras ningún equipo.</p>
                        <Link :href="route('squads.create')" class="text-red-500 hover:text-red-400 font-medium text-sm">Crear mi primer equipo</Link>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <span class="text-yellow-500 mr-2 text-xl">🤝</span> Equipos a los que pertenezco
                    </h2>

                    <div v-if="memberSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div 
                            v-for="squad in memberSquads" 
                            :key="squad.id" 
                            class="bg-[#181a20] border border-gray-800 rounded-xl p-5 hover:border-gray-600 transition-colors flex flex-col justify-between"
                        >
                            <div>
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-white">{{ squad.squad_name }}</h3>
                                    <span class="bg-gray-800 text-gray-400 text-[10px] font-bold px-2 py-1 rounded border border-gray-700 uppercase tracking-wider">
                                        Miembro
                                    </span>
                                </div>

                                <div class="space-y-3 text-sm mb-6">
                                    <div class="flex justify-between items-center border-b border-gray-800 pb-2">
                                        <span class="text-gray-400">Líder:</span>
                                        <span class="text-white font-medium">{{ squad.leader_name }}</span>
                                    </div>
                                    <div class="flex justify-between items-center border-b border-gray-800 pb-2">
                                        <span class="text-gray-400">Tu Rol:</span>
                                        <span class="text-white font-medium">{{ squad.role }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-1">
                                        <span class="text-gray-400">Tareas pendientes:</span>
                                        <span class="bg-blue-600 text-white font-bold text-xs px-2 py-0.5 rounded">
                                            {{ squad.pending_tasks }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="bg-[#181a20] border border-dashed border-gray-700 rounded-xl p-8 text-center">
                        <p class="text-gray-500">No perteneces a ningún equipo por el momento.</p>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>