<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    managedSquads: Array,
    memberSquads: Array
});
</script>

<template>
    <Head title="Mis Squads | Developer" />
        <div class="mb-8 border-l-4 border-green-500 pl-4 flex justify-between items-end">
            <div>
                <h1 class="text-white font-black text-4xl tracking-tighter">MIS SQUADS</h1>
                <p class="text-gray-500 font-mono mt-2">GESTIONA O REVISA TUS EQUIPOS DE DESARROLLO</p>
            </div>
            
            <Link 
                v-if="managedSquads.length === 0"
                :href="route('squads.create')" 
                class="px-4 py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 transition text-sm flex items-center gap-2 shadow-[2px_2px_0px_0px_rgba(255,255,255,0.2)]"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                NUEVO SQUAD
            </Link>

            <div 
                v-else
                title="Ya eres líder de un equipo. No puedes crear otro."
                class="px-4 py-2 bg-gray-900/80 text-gray-600 font-black border-2 border-gray-800 cursor-not-allowed text-sm flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                LÍMITE ALCANZADO
            </div>
        </div>
    <div class="mb-12">
        <h2 class="text-xl font-black text-white tracking-tighter mb-6 flex items-center gap-2">
            <span class="text-yellow-500">👑</span> SQUADS LIDERADOS
        </h2>

        <div v-if="managedSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
                v-for="squad in managedSquads" 
                :key="squad.id" 
                class="bg-white border-2 border-slate-200 p-6 flex flex-col justify-between hover:-translate-y-1 transition-transform duration-300"
            >
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-black text-slate-900 tracking-tight uppercase">{{ squad.squad_name }}</h3>
                        <span class="bg-[#E85D75]/10 text-[#E85D75] text-[10px] font-bold px-2 py-1 border border-[#E85D75]/50 uppercase tracking-widest">
                            LÍDER
                        </span>
                    </div>

                    <div class="space-y-3 font-mono text-xs text-slate-600 mb-6">
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span>ESTATUS</span>
                            <span class="text-[#2D6A4F] font-bold flex items-center gap-1">
                                <div class="w-2 h-2 rounded-full bg-[#2D6A4F]"></div> {{ squad.status }}
                            </span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span>MIEMBROS</span>
                            <span class="font-bold text-slate-800">{{ squad.members_count }} / {{ squad.max_members }}</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span>FONDOS POR COBRAR</span>
                            <span class="text-green-600 font-bold">${{ squad.pending_funds }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 mt-auto">
                    <Link 
                        :href="route('squads.edit', squad.id)" 
                        class="flex-1 text-center bg-[#E85D75] hover:bg-[#D94F6A] text-white font-bold py-2 text-xs uppercase tracking-widest transition-colors"
                    >
                        ADMINISTRAR
                    </Link>
                    <button class="flex-1 bg-white border-2 border-slate-300 hover:border-slate-400 text-slate-600 font-bold py-2 text-xs uppercase tracking-widest transition-colors">
                        PETICIONES ({{ squad.pending_requests }})
                    </button>
                </div>
            </div>
        </div>

        <div v-else class="bg-gray-900/60 border-2 border-dashed border-gray-700 p-8 text-center">
            <p class="text-gray-500 font-mono text-sm mb-4">AÚN NO LIDERAS NINGÚN EQUIPO.</p>
        </div>
    </div>

    <div>
        <h2 class="text-xl font-black text-white tracking-tighter mb-6 flex items-center gap-2">
            <span class="text-green-500">🤝</span> SQUADS ASOCIADOS
        </h2>

        <div v-if="memberSquads.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
                v-for="squad in memberSquads" 
                :key="squad.id" 
                class="bg-white border-2 border-slate-200 p-6 flex flex-col justify-between hover:-translate-y-1 transition-transform duration-300"
            >
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-black text-slate-900 tracking-tight uppercase">{{ squad.squad_name }}</h3>
                        <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-1 border border-slate-300 uppercase tracking-widest">
                            MIEMBRO
                        </span>
                    </div>

                    <div class="space-y-3 font-mono text-xs text-slate-600 mb-6">
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span>LÍDER</span>
                            <span class="font-bold text-slate-800">{{ squad.leader_name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span>TU ROL</span>
                            <span class="font-bold text-slate-800">{{ squad.role }}</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span>TAREAS PENDIENTES</span>
                            <span class="bg-[#2D6A4F] text-white font-bold px-2 py-0.5">{{ squad.pending_tasks }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="bg-gray-900/60 border-2 border-dashed border-gray-700 p-8 text-center">
            <p class="text-gray-500 font-mono text-sm">NO PERTENECES A NINGÚN EQUIPO POR EL MOMENTO.</p>
        </div>
    </div>
</template>